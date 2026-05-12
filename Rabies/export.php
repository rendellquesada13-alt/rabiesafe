<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin.php');
    exit;
}

include_once 'connect.php';

$tables    = ['users','posts','post_images','comments','likes','followings'];
$skip_cols = ['photo','profile_picture','profile_pic'];
$filename  = 'RabieSafe_Export_' . date('Y-m-d_His') . '.xlsx';

function xml_esc($v) {
    return htmlspecialchars((string)$v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

// Shared strings
$shared_strings = [];
$ss_index = [];
function add_ss($val) {
    global $shared_strings, $ss_index;
    $key = (string)$val;
    if (!isset($ss_index[$key])) {
        $ss_index[$key] = count($shared_strings);
        $shared_strings[] = $key;
    }
    return $ss_index[$key];
}

// Column letter (0-indexed)
function col_letter($n) {
    $n++; $letters = '';
    while ($n > 0) {
        $n--;
        $letters = chr(65 + ($n % 26)) . $letters;
        $n = intdiv($n, 26);
    }
    return $letters;
}

// Styles: 0=normal, 1=header, 2=approved/active, 3=pending, 4=rejected/banned
function make_styles() {
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
 <fonts count="5">
  <font><sz val="10"/><name val="Arial"/></font>
  <font><sz val="10"/><b/><name val="Arial"/><color rgb="FFFFFFFF"/></font>
  <font><sz val="10"/><b/><name val="Arial"/><color rgb="FF166534"/></font>
  <font><sz val="10"/><b/><name val="Arial"/><color rgb="FFc05621"/></font>
  <font><sz val="10"/><b/><name val="Arial"/><color rgb="FF991b1b"/></font>
 </fonts>
 <fills count="6">
  <fill><patternFill patternType="none"/></fill>
  <fill><patternFill patternType="gray125"/></fill>
  <fill><patternFill patternType="solid"><fgColor rgb="FF1a2e5a"/></patternFill></fill>
  <fill><patternFill patternType="solid"><fgColor rgb="FFf0fdf4"/></patternFill></fill>
  <fill><patternFill patternType="solid"><fgColor rgb="FFfff7ed"/></patternFill></fill>
  <fill><patternFill patternType="solid"><fgColor rgb="FFfff0f0"/></patternFill></fill>
 </fills>
 <borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>
 <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
 <cellXfs count="5">
  <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"><alignment vertical="center"/></xf>
  <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0"><alignment horizontal="center" vertical="center"/></xf>
  <xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0"><alignment vertical="center"/></xf>
  <xf numFmtId="0" fontId="3" fillId="4" borderId="0" xfId="0"><alignment vertical="center"/></xf>
  <xf numFmtId="0" fontId="4" fillId="5" borderId="0" xfId="0"><alignment vertical="center"/></xf>
 </cellXfs>
</styleSheet>';
}

// Build sheets
$sheets_xml  = [];
$sheet_names = [];
$text_cols   = ['username','email','bio','description','comment_text','location',
                'symptoms_text','status','profile_name','commentername','likername',
                'following','password','created_at','updated_at','time_stamp'];

foreach ($tables as $table) {
    $ex = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (!$ex || mysqli_num_rows($ex) === 0) continue;

    $cr = mysqli_query($conn, "SHOW COLUMNS FROM `$table`");
    $columns = []; $col_types = [];
    while ($c = mysqli_fetch_assoc($cr)) {
        $is_blob = stripos($c['Type'],'blob') !== false;
        if (!in_array($c['Field'], $GLOBALS['skip_cols']) && !$is_blob) {
            $columns[] = $c['Field'];
            $col_types[$c['Field']] = strtolower($c['Type']);
        }
    }
    if (empty($columns)) continue;

    $rr = mysqli_query($conn, "SELECT `".implode('`,`',$columns)."` FROM `$table` ORDER BY 1 ASC");

    $xml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
    $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
    $xml .= '<cols>';
    foreach ($columns as $i => $col) {
        $w = in_array($col,['description','bio','comment_text','symptoms_text']) ? 42 : 20;
        $xml .= '<col min="'.($i+1).'" max="'.($i+1).'" width="'.$w.'" customWidth="1"/>';
    }
    $xml .= '</cols><sheetData>';

    // Header
    $xml .= '<row r="1" ht="20" customHeight="1">';
    foreach ($columns as $i => $col) {
        $cl = col_letter($i);
        $xi = add_ss(strtoupper(str_replace('_',' ',$col)));
        $xml .= '<c r="'.$cl.'1" t="s" s="1"><v>'.$xi.'</v></c>';
    }
    $xml .= '</row>';

    // Data
    $rn = 2;
    if ($rr) {
        while ($row = mysqli_fetch_assoc($rr)) {
            $xml .= '<row r="'.$rn.'">';
            foreach ($columns as $i => $col) {
                $cl  = col_letter($i);
                $val = $row[$col] ?? '';
                $ref = $cl.$rn;
                $s   = '0';
                if ($col === 'status') {
                    if ($val==='approved'||$val==='active') $s='2';
                    elseif ($val==='pending') $s='3';
                    elseif ($val==='rejected'||$val==='banned') $s='4';
                }
                if ($val===null||$val==='') {
                    $xml .= '<c r="'.$ref.'" s="'.$s.'"/>';
                } elseif (is_numeric($val) && !in_array($col,$GLOBALS['text_cols'])) {
                    $xml .= '<c r="'.$ref.'" t="n" s="'.$s.'"><v>'.xml_esc($val).'</v></c>';
                } else {
                    $xi  = add_ss($val);
                    $xml .= '<c r="'.$ref.'" t="s" s="'.$s.'"><v>'.$xi.'</v></c>';
                }
            }
            $xml .= '</row>';
            $rn++;
        }
    }
    $xml .= '</sheetData></worksheet>';

    $sheets_xml[]  = $xml;
    $sheet_names[] = ucfirst(str_replace('_',' ',$table));
}

// Shared strings XML
$ss_xml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
$ss_xml .= '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="'.count($shared_strings).'" uniqueCount="'.count($shared_strings).'">';
foreach ($shared_strings as $s) {
    $ss_xml .= '<si><t xml:space="preserve">'.xml_esc($s).'</t></si>';
}
$ss_xml .= '</sst>';

// Workbook XML
$wb  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
$wb .= '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>';
foreach ($sheet_names as $i => $name) {
    $wb .= '<sheet name="'.xml_esc($name).'" sheetId="'.($i+1).'" r:id="rId'.($i+1).'"/>';
}
$wb .= '</sheets></workbook>';

// Workbook rels
$n = count($sheet_names);
$wr  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
$wr .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
foreach ($sheet_names as $i => $name) {
    $wr .= '<Relationship Id="rId'.($i+1).'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet'.($i+1).'.xml"/>';
}
$wr .= '<Relationship Id="rId'.($n+1).'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';
$wr .= '<Relationship Id="rId'.($n+2).'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
$wr .= '</Relationships>';

// Root rels
$rr2  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
$rr2 .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
$rr2 .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>';
$rr2 .= '</Relationships>';

// Content types
$ct  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
$ct .= '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">';
$ct .= '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>';
$ct .= '<Default Extension="xml" ContentType="application/xml"/>';
$ct .= '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
foreach ($sheet_names as $i => $name) {
    $ct .= '<Override PartName="/xl/worksheets/sheet'.($i+1).'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
}
$ct .= '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>';
$ct .= '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
$ct .= '</Types>';

// Build ZIP
$tmp = sys_get_temp_dir() . '/' . uniqid('rabies_') . '.xlsx';
$zip = new ZipArchive();
if ($zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die('ZipArchive is not available on this server.');
}
$zip->addFromString('[Content_Types].xml',        $ct);
$zip->addFromString('_rels/.rels',                $rr2);
$zip->addFromString('xl/workbook.xml',            $wb);
$zip->addFromString('xl/_rels/workbook.xml.rels', $wr);
$zip->addFromString('xl/styles.xml',              make_styles());
$zip->addFromString('xl/sharedStrings.xml',       $ss_xml);
foreach ($sheets_xml as $i => $sxml) {
    $zip->addFromString('xl/worksheets/sheet'.($i+1).'.xml', $sxml);
}
$zip->close();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Content-Length: '.filesize($tmp));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
readfile($tmp);
unlink($tmp);
exit;
?>