<?php

namespace App\Services\Crew;

use ZipArchive;

/**
 * Dependency-free OOXML (.xlsx) 3-sheet workbook generator using native PHP ZipArchive.
 */
class XlsxExportService
{
    /**
     * Generate a multi-sheet .xlsx file and return its temporary path.
     *
     * @param array<int, array{name: string, rows: array<int, array<int, mixed>>}> $sheets
     */
    public function createWorkbook(array $sheets): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'fixs_recap_') . '.xlsx';
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Tidak dapat membuat berkas Excel (.xlsx).');
        }

        $contentTypesOverrides = [];
        $workbookSheetsXml = [];
        $workbookRelsXml = [];

        foreach ($sheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $safeName = $this->sanitizeSheetName($sheet['name']);
            $contentTypesOverrides[] = '<Override PartName="/xl/worksheets/sheet' . $sheetNum . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $workbookSheetsXml[] = '<sheet name="' . $this->xmlEscape($safeName) . '" sheetId="' . $sheetNum . '" r:id="rId' . $sheetNum . '"/>';
            $workbookRelsXml[] = '<Relationship Id="rId' . $sheetNum . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $sheetNum . '.xml"/>';

            $zip->addFromString("xl/worksheets/sheet{$sheetNum}.xml", $this->buildSheetXml($sheet['rows']));
        }

        $styleRelId = count($sheets) + 1;
        $workbookRelsXml[] = '<Relationship Id="rId' . $styleRelId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . implode('', $contentTypesOverrides)
            . '</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . implode('', $workbookSheetsXml) . '</sheets>'
            . '</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . implode('', $workbookRelsXml)
            . '</Relationships>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="10"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF18181B"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFE2E8F0"/></left><right style="thin"><color rgb="FFE2E8F0"/></right><top style="thin"><color rgb="FFE2E8F0"/></top><bottom style="thin"><color rgb="FFE2E8F0"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '</cellXfs>'
            . '</styleSheet>');

        $zip->close();

        return $tmpFile;
    }

    private function buildSheetXml(array $rows): string
    {
        $rowsXml = [];
        foreach ($rows as $rowIdx => $row) {
            $rNum = $rowIdx + 1;
            $style = $rNum === 1 ? ' s="1"' : ' s="0"';
            $cellsXml = [];
            foreach (array_values($row) as $colIdx => $val) {
                $colLetter = $this->colLetter($colIdx);
                $ref = $colLetter . $rNum;
                if (is_int($val) || is_float($val)) {
                    $cellsXml[] = '<c r="' . $ref . '"' . $style . '><v>' . $val . '</v></c>';
                } else {
                    $str = $this->xmlEscape((string) ($val ?? ''));
                    $cellsXml[] = '<c r="' . $ref . '" t="inlineStr"' . $style . '><is><t>' . $str . '</t></is></c>';
                }
            }
            $rowsXml[] = '<row r="' . $rNum . '">' . implode('', $cellsXml) . '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . implode('', $rowsXml) . '</sheetData>'
            . '</worksheet>';
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $n = intdiv($n - 1, 26);
        }
        return $letter;
    }

    private function sanitizeSheetName(string $name): string
    {
        $clean = preg_replace('/[\\\\\/\?\*\[\]\:]/', ' ', $name);
        return mb_substr(trim($clean) ?: 'Sheet', 0, 31);
    }

    private function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
