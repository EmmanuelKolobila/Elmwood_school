<?php
/**
 * Spreadsheet Helper (Pure PHP .xlsx & .csv Parser / Generator)
 * Works cleanly on PHP 8+ with zlib & SimpleXML without external dependencies
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

class SpreadsheetHelper
{
    /**
     * Parse uploaded CSV or XLSX file into a 2D array of rows
     */
    public static function parseUploadedFile(string $tmpPath, string $originalName): array
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($ext === 'csv' || $ext === 'txt') {
            return self::parseCsv($tmpPath);
        }
        if ($ext === 'xlsx') {
            return self::parseXlsx($tmpPath);
        }

        return ['success' => false, 'message' => 'Unsupported file format. Please upload an .xlsx Excel workbook or .csv file.'];
    }

    /**
     * Parse UTF-8 / BOM CSV
     */
    public static function parseCsv(string $path): array
    {
        if (!is_readable($path)) {
            return ['success' => false, 'message' => 'Cannot read uploaded CSV file.'];
        }

        $rows = [];
        $handle = fopen($path, 'rb');
        if (!$handle) {
            return ['success' => false, 'message' => 'Failed to open CSV file.'];
        }

        // Strip UTF-8 BOM if present
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        while (($data = fgetcsv($handle)) !== false) {
            // Skip completely blank lines
            if (count($data) === 1 && trim((string)$data[0]) === '') {
                continue;
            }
            $rows[] = array_map(fn($v) => trim((string)$v), $data);
        }
        fclose($handle);

        return ['success' => true, 'rows' => $rows];
    }

    /**
     * Pure-PHP XLSX reader (extracts xl/sharedStrings.xml and first worksheet from PKZip stream)
     */
    public static function parseXlsx(string $path): array
    {
        $raw = @file_get_contents($path);
        if ($raw === false || substr($raw, 0, 2) !== 'PK') {
            return ['success' => false, 'message' => 'Invalid .xlsx Excel file (ZIP archive header not found).'];
        }

        $entries = self::extractZipEntries($raw);
        if (empty($entries)) {
            return ['success' => false, 'message' => 'Unable to extract Excel workbook contents. Try saving as .csv or standard .xlsx.'];
        }

        // Load sharedStrings if present
        $sharedStrings = [];
        if (isset($entries['xl/sharedStrings.xml'])) {
            $ssXml = @simplexml_load_string($entries['xl/sharedStrings.xml']);
            if ($ssXml) {
                foreach ($ssXml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string)$si->t;
                    } elseif (isset($si->r)) {
                        $txt = '';
                        foreach ($si->r as $run) {
                            $txt .= (string)$run->t;
                        }
                        $sharedStrings[] = $txt;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetXmlStr = $entries['xl/worksheets/sheet1.xml'] ?? null;
        if (!$sheetXmlStr) {
            foreach ($entries as $name => $content) {
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                    $sheetXmlStr = $content;
                    break;
                }
            }
        }

        if (!$sheetXmlStr) {
            return ['success' => false, 'message' => 'No worksheet found inside the uploaded .xlsx file.'];
        }

        $sheetXml = @simplexml_load_string($sheetXmlStr);
        if (!$sheetXml || !isset($sheetXml->sheetData)) {
            return ['success' => false, 'message' => 'Worksheet XML could not be parsed.'];
        }

        $rows = [];
        foreach ($sheetXml->sheetData->row as $rowNode) {
            $rowArr = [];
            $maxCol = -1;
            foreach ($rowNode->c as $cell) {
                $ref = (string)$cell['r'];
                $colIdx = self::colLettersToIndex(preg_replace('/\d+/', '', $ref));
                $type = (string)$cell['t'];
                $val = '';
                if ($type === 's') {
                    $idx = (int)$cell->v;
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string)($cell->is->t ?? '');
                } else {
                    $val = (string)($cell->v ?? '');
                }
                $rowArr[$colIdx] = trim($val);
                if ($colIdx > $maxCol) {
                    $maxCol = $colIdx;
                }
            }
            if ($maxCol >= 0) {
                $dense = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $dense[] = $rowArr[$i] ?? '';
                }
                if (implode('', $dense) !== '') {
                    $rows[] = $dense;
                }
            }
        }

        return ['success' => true, 'rows' => $rows];
    }

    /**
     * Minimal pure-PHP PKZIP extractor using Central Directory (handles Data Descriptors cleanly)
     */
    private static function extractZipEntries(string $raw): array
    {
        $entries = [];
        $len = strlen($raw);
        // Locate End of Central Directory (PK\x05\x06)
        $eocdPos = strrpos($raw, "\x50\x4b\x05\x06");
        if ($eocdPos === false || $eocdPos + 22 > $len) {
            return [];
        }

        $eocd = unpack('vdisk/vcdDisk/vcdEntries/vtotalEntries/VcdSize/VcdOffset/vcommentLen', substr($raw, $eocdPos + 4, 18));
        $cdOffset = $eocd['cdOffset'];
        $totalEntries = $eocd['totalEntries'];

        $pos = $cdOffset;
        for ($i = 0; $i < $totalEntries && $pos + 46 <= $len; $i++) {
            if (substr($raw, $pos, 4) !== "\x50\x4b\x01\x02") {
                break;
            }
            $hdr = unpack('vverMade/vverNeed/vflag/vcomp/vmtime/vmdate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen/vcommLen/vdisk/vintAttr/VextAttr/VlocalOffset', substr($raw, $pos + 4, 42));
            $name = substr($raw, $pos + 46, $hdr['nameLen']);
            $pos += 46 + $hdr['nameLen'] + $hdr['extraLen'] + $hdr['commLen'];

            $lPos = $hdr['localOffset'];
            if (substr($raw, $lPos, 4) !== "\x50\x4b\x03\x04") {
                continue;
            }
            $lh = unpack('vnameLen/vextraLen', substr($raw, $lPos + 26, 4));
            $dataStart = $lPos + 30 + $lh['nameLen'] + $lh['extraLen'];
            $compData = substr($raw, $dataStart, $hdr['compSize']);

            if ($hdr['comp'] === 0) {
                $entries[$name] = $compData;
            } elseif ($hdr['comp'] === 8 && function_exists('gzinflate')) {
                $uncomp = @gzinflate($compData);
                if ($uncomp !== false) {
                    $entries[$name] = $uncomp;
                }
            }
        }

        return $entries;
    }

    private static function colLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0, $n = strlen($letters); $i < $n; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $index - 1);
    }

    /**
     * Stream a downloadable CSV (Excel-compatible UTF-8 with BOM)
     */
    public static function downloadCsv(string $filename, array $headers, array $rows): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'wb');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $headers);
        foreach ($rows as $r) {
            fputcsv($out, $r);
        }
        fclose($out);
        exit;
    }
}
