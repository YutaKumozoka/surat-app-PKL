<?php
/**
 * Core/DocxGenerator.php
 * Generator Naskah Dinas Resmi .docx (Office OpenXML murni tanpa composer)
 */
class DocxGenerator
{
    private static array $namaBulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    public static function generate(array $surat): string
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'docx_');
        $zip = new ZipArchive();

        if ($zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Gagal membuat arsip dokumen .docx sementara.");
        }

        // Tanggal terformat
        $tglObj  = strtotime($surat['tanggal_surat']);
        $tglHari = date('j', $tglObj);
        $tglBln  = self::$namaBulanIndo[(int)date('n', $tglObj)] ?? date('F', $tglObj);
        $tglThn  = date('Y', $tglObj);
        $tanggalFormatted = $tglHari . ' ' . $tglBln . ' ' . $tglThn;

        // Logo dari URL Publik resmi (INSTANSI_LOGO_URL)
        $logoData = null;
        $cacheLogo = ROOT_PATH . '/public/img/logo_cache.png';

        if (file_exists($cacheLogo) && filesize($cacheLogo) > 1000) {
            $logoData = @file_get_contents($cacheLogo);
        } elseif (defined('INSTANSI_LOGO_URL') && !empty(INSTANSI_LOGO_URL)) {
            $ctx = stream_context_create([
                'http' => [
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                    'timeout'    => 5
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ]
            ]);
            $downloaded = @file_get_contents(INSTANSI_LOGO_URL, false, $ctx);
            if ($downloaded !== false && strlen($downloaded) > 1000) {
                $logoData = $downloaded;
                @file_put_contents($cacheLogo, $downloaded);
            }
        }
        $hasLogo = !empty($logoData);

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  ' . ($hasLogo ? '<Default Extension="png" ContentType="image/png"/>' : '') . '
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>');

        // 3. word/_rels/document.xml.rels
        $docRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
  ' . ($hasLogo ? '<Relationship Id="rIdLogo" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/image1.png"/>' : '') . '
</Relationships>';
        $zip->addFromString('word/_rels/document.xml.rels', $docRels);

        // 4. Logo media
        if ($hasLogo && !empty($logoData)) {
            $zip->addFromString('word/media/image1.png', $logoData);
        }

        // 5. word/styles.xml (Default Times New Roman)
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:docDefaults>
    <w:rPrDefault>
      <w:rPr>
        <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/>
        <w:sz w:val="22"/>
        <w:szCs w:val="22"/>
        <w:lang w:val="id-ID"/>
      </w:rPr>
    </w:rPrDefault>
    <w:pPrDefault>
      <w:pPr>
        <w:spacing w:line="276" w:lineRule="auto" w:after="0"/>
      </w:pPr>
    </w:pPrDefault>
  </w:docDefaults>
</w:styles>';
        $zip->addFromString('word/styles.xml', $stylesXml);

        // 6. word/document.xml
        $xmlLogo = '';
        if ($hasLogo) {
            $xmlLogo = '<w:p>
              <w:pPr><w:jc w:val="center"/></w:pPr>
              <w:r>
                <w:drawing>
                  <wp:inline distT="0" distB="0" distL="0" distR="0">
                    <wp:extent cx="750000" cy="750000"/>
                    <wp:docPr id="1" name="Logo"/>
                    <a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">
                      <a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">
                        <pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">
                          <pic:nvPicPr>
                            <pic:cNvPr id="0" name="Logo.png"/>
                            <pic:cNvPicPr/>
                          </pic:nvPicPr>
                          <pic:blipFill>
                            <a:blip r:embed="rIdLogo"/>
                            <a:stretch><a:fillRect/></a:stretch>
                          </pic:blipFill>
                          <pic:spPr>
                            <a:xfrm><a:off x="0" y="0"/><a:ext cx="750000" cy="750000"/></a:xfrm>
                            <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
                          </pic:spPr>
                        </pic:pic>
                      </a:graphicData>
                    </a:graphic>
                  </wp:inline>
                </w:drawing>
              </w:r>
            </w:p>';
        }

        // Hal surat (diketik manual oleh user, atau fallback ke kategori)
        $halText = !empty($surat['perihal']) ? $surat['perihal'] : (!empty($surat['nama_kategori']) ? $surat['nama_kategori'] : '-');

        // Isi surat (dari Isi Ringkas Surat / isi_ringkas, tanpa memasukkan keterangan/seksi pengelola)
        $isiSuratXml = '';
        $isiSuratXml .= '<w:p><w:pPr><w:spacing w:after="160"/></w:pPr><w:r><w:t>Dengan hormat,</w:t></w:r></w:p>';
        
        $isiRingkas = trim(!empty($surat['isi_ringkas']) ? $surat['isi_ringkas'] : ($surat['perihal'] ?? ''));
        $paragrafs  = explode("\n", $isiRingkas);
        if (count($paragrafs) > 1) {
            foreach ($paragrafs as $par) {
                $parClean = trim($par);
                if (!empty($parClean)) {
                    $isiSuratXml .= '<w:p>
                      <w:pPr>
                        <w:ind w:firstLine="567"/>
                        <w:jc w:val="both"/>
                        <w:spacing w:after="160" w:line="300" w:lineRule="auto"/>
                      </w:pPr>
                      <w:r><w:t>' . htmlspecialchars($parClean, ENT_XML1, 'UTF-8') . '</w:t></w:r>
                    </w:p>';
                }
            }
        } else {
            $kalimat = (stripos($isiRingkas, 'sehubungan') === 0 || stripos($isiRingkas, 'dengan ini') === 0)
                ? $isiRingkas
                : 'Sehubungan dengan ' . $isiRingkas . ', bersama ini kami sampaikan surat resmi untuk dapat dipergunakan sebagaimana mestinya.';
            $isiSuratXml .= '<w:p>
              <w:pPr>
                <w:ind w:firstLine="567"/>
                <w:jc w:val="both"/>
                <w:spacing w:after="160" w:line="300" w:lineRule="auto"/>
              </w:pPr>
              <w:r><w:t>' . htmlspecialchars($kalimat, ENT_XML1, 'UTF-8') . '</w:t></w:r>
            </w:p>';
        }

        $isiSuratXml .= '<w:p>
          <w:pPr>
            <w:ind w:firstLine="567"/>
            <w:jc w:val="both"/>
            <w:spacing w:after="240" w:line="300" w:lineRule="auto"/>
          </w:pPr>
          <w:r><w:t>Demikian disampaikan, atas perhatian dan kerja sama Saudara diucapkan terima kasih.</w:t></w:r>
        </w:p>';

        // Penerima multiline
        $penerimaLines = explode("\n", trim($surat['penerima']));
        $penerimaXml = '<w:p><w:pPr><w:spacing w:after="40"/></w:pPr><w:r><w:t>Yth.  ' . htmlspecialchars(trim($penerimaLines[0]), ENT_XML1, 'UTF-8') . '</w:t></w:r></w:p>';
        for ($i = 1; $i < count($penerimaLines); $i++) {
            $line = trim($penerimaLines[$i]);
            if (!empty($line)) {
                $penerimaXml .= '<w:p><w:pPr><w:ind w:left="420"/><w:spacing w:after="40"/></w:pPr><w:r><w:t>' . htmlspecialchars($line, ENT_XML1, 'UTF-8') . '</w:t></w:r></w:p>';
            }
        }
        $penerimaXml .= '<w:p><w:pPr><w:ind w:left="420"/><w:spacing w:after="40"/></w:pPr><w:r><w:t>di -</w:t></w:r></w:p>';
        $penerimaXml .= '<w:p><w:pPr><w:ind w:left="720"/><w:spacing w:after="220"/></w:pPr><w:r><w:t>Tempat</w:t></w:r></w:p>';

        $lampiranText = !empty($surat['lampiran']) ? htmlspecialchars($surat['lampiran'], ENT_XML1, 'UTF-8') : '-';

        $docXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"
            xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
            xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
            xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"
            xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing">
  <w:body>

    <!-- KOP SURAT TABLE -->
    <w:tbl>
      <w:tblPr>
        <w:tblW w:w="9000" w:type="dxa"/>
        <w:jc w:val="center"/>
        <w:tblBorders>
          <w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/>
          <w:insideH w:val="none"/><w:insideV w:val="none"/>
        </w:tblBorders>
      </w:tblPr>
      <w:tblGrid>
        <w:gridCol w:w="1300"/>
        <w:gridCol w:w="7700"/>
      </w:tblGrid>
      <w:tr>
        <!-- Cell 1: Logo -->
        <w:tc>
          <w:tcPr>
            <w:tcW w:w="1300" w:type="dxa"/>
            <w:vAlign w:val="center"/>
          </w:tcPr>
          ' . $xmlLogo . '
        </w:tc>
        <!-- Cell 2: Teks Kop Surat -->
        <w:tc>
          <w:tcPr>
            <w:tcW w:w="7700" w:type="dxa"/>
            <w:vAlign w:val="center"/>
          </w:tcPr>
          <w:p>
            <w:pPr><w:jc w:val="center"/><w:spacing w:line="240" w:lineRule="auto" w:after="0"/></w:pPr>
            <w:r><w:rPr><w:sz w:val="22"/></w:rPr><w:t>' . INSTANSI_INDUK_1 . '</w:t></w:r>
          </w:p>
          <w:p>
            <w:pPr><w:jc w:val="center"/><w:spacing w:line="240" w:lineRule="auto" w:after="0"/></w:pPr>
            <w:r><w:rPr><w:sz w:val="22"/></w:rPr><w:t>' . INSTANSI_INDUK_2 . '</w:t></w:r>
          </w:p>
          <w:p>
            <w:pPr><w:jc w:val="center"/><w:spacing w:line="240" w:lineRule="auto" w:after="0"/></w:pPr>
            <w:r><w:rPr><w:sz w:val="22"/></w:rPr><w:t>' . INSTANSI_KANWIL . '</w:t></w:r>
          </w:p>
          <w:p>
            <w:pPr><w:jc w:val="center"/><w:spacing w:line="240" w:lineRule="auto" w:after="20"/></w:pPr>
            <w:r><w:rPr><w:b/><w:sz w:val="22"/></w:rPr><w:t>' . INSTANSI_NAMA . '</w:t></w:r>
          </w:p>
          <w:p>
            <w:pPr><w:jc w:val="center"/><w:spacing w:line="220" w:lineRule="auto" w:after="0"/></w:pPr>
            <w:r><w:rPr><w:sz w:val="19"/></w:rPr><w:t>' . INSTANSI_ALAMAT . ' Telepon/Faksimile : ' . INSTANSI_TELP . ' Pos-el : ' . INSTANSI_EMAIL . '</w:t></w:r>
          </w:p>
        </w:tc>
      </w:tr>
    </w:tbl>

    <!-- GARIS GANDA KOP SURAT RESMI (OpenXML Double Border) -->
    <w:p>
      <w:pPr>
        <w:pBdr>
          <w:bottom w:val="double" w:sz="18" w:space="4" w:color="000000"/>
        </w:pBdr>
        <w:spacing w:after="200" w:line="240" w:lineRule="auto"/>
      </w:pPr>
    </w:p>

    <!-- METADATA SURAT (Nomor, Sifat, Lampiran, Hal & Tanggal) -->
    <w:tbl>
      <w:tblPr>
        <w:tblW w:w="9000" w:type="dxa"/>
        <w:jc w:val="center"/>
        <w:tblBorders>
          <w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/>
          <w:insideH w:val="none"/><w:insideV w:val="none"/>
        </w:tblBorders>
      </w:tblPr>
      <w:tblGrid>
        <w:gridCol w:w="1100"/>
        <w:gridCol w:w="250"/>
        <w:gridCol w:w="4650"/>
        <w:gridCol w:w="3000"/>
      </w:tblGrid>
      <w:tr>
        <w:tc><w:tcPr><w:tcW w:w="1100" w:type="dxa"/></w:tcPr><w:p><w:r><w:t>Nomor</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="250" w:type="dxa"/></w:tcPr><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:t>:</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="4650" w:type="dxa"/></w:tcPr><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>' . htmlspecialchars($surat['nomor_surat'], ENT_XML1, 'UTF-8') . '</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="3000" w:type="dxa"/></w:tcPr><w:p><w:pPr><w:jc w:val="right"/></w:pPr><w:r><w:t>' . $tanggalFormatted . '</w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:tcPr><w:tcW w:w="1100" w:type="dxa"/></w:tcPr><w:p><w:r><w:t>Sifat</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="250" w:type="dxa"/></w:tcPr><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:t>:</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="4650" w:type="dxa"/></w:tcPr><w:p><w:r><w:t>Biasa</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="3000" w:type="dxa"/></w:tcPr><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:tcPr><w:tcW w:w="1100" w:type="dxa"/></w:tcPr><w:p><w:r><w:t>Lampiran</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="250" w:type="dxa"/></w:tcPr><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:t>:</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="4650" w:type="dxa"/></w:tcPr><w:p><w:r><w:t>' . $lampiranText . '</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="3000" w:type="dxa"/></w:tcPr><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
      </w:tr>
      <w:tr>
        <w:tc><w:tcPr><w:tcW w:w="1100" w:type="dxa"/></w:tcPr><w:p><w:r><w:t>Hal</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="250" w:type="dxa"/></w:tcPr><w:p><w:pPr><w:jc w:val="center"/></w:pPr><w:r><w:t>:</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="4650" w:type="dxa"/></w:tcPr><w:p><w:r><w:t>' . htmlspecialchars($halText, ENT_XML1, 'UTF-8') . '</w:t></w:r></w:p></w:tc>
        <w:tc><w:tcPr><w:tcW w:w="3000" w:type="dxa"/></w:tcPr><w:p><w:r><w:t></w:t></w:r></w:p></w:tc>
      </w:tr>
    </w:tbl>

    <w:p><w:pPr><w:spacing w:after="160"/></w:pPr></w:p>

    <!-- TUJUAN SURAT -->
    ' . $penerimaXml . '

    <!-- BADAN / ISI SURAT -->
    ' . $isiSuratXml . '

    <!-- TANDA TANGAN (Kanan Bawah) -->
    <w:tbl>
      <w:tblPr>
        <w:tblW w:w="9000" w:type="dxa"/>
        <w:jc w:val="center"/>
        <w:tblBorders>
          <w:top w:val="none"/><w:left w:val="none"/><w:bottom w:val="none"/><w:right w:val="none"/>
          <w:insideH w:val="none"/><w:insideV w:val="none"/>
        </w:tblBorders>
      </w:tblPr>
      <w:tblGrid>
        <w:gridCol w:w="5000"/>
        <w:gridCol w:w="4000"/>
      </w:tblGrid>
      <w:tr>
        <w:tc>
          <w:tcPr><w:tcW w:w="5000" w:type="dxa"/></w:tcPr>
          <w:p><w:r><w:t></w:t></w:r></w:p>
        </w:tc>
        <w:tc>
          <w:tcPr><w:tcW w:w="4000" w:type="dxa"/></w:tcPr>
          <w:p><w:r><w:t>' . INSTANSI_KEPALA_JABATAN . '</w:t></w:r></w:p>
          <w:p><w:r><w:t>' . INSTANSI_KEPALA_UNIT . ',</w:t></w:r></w:p>
          <w:p><w:pPr><w:spacing w:before="900" w:after="0"/></w:pPr><w:r><w:rPr><w:b/><w:u w:val="single"/></w:rPr><w:t>' . INSTANSI_KEPALA_NAMA . '</w:t></w:r></w:p>
          <w:p><w:r><w:rPr><w:sz w:val="20"/></w:rPr><w:t>' . INSTANSI_KEPALA_NIP . '</w:t></w:r></w:p>
        </w:tc>
      </w:tr>
    </w:tbl>

    <!-- SECTION SETUP: F4 / Folio Page (215mm x 330mm) & Margins -->
    <w:sectPr>
      <w:pgSz w:w="12189" w:h="18709"/>
      <w:pgMar w:top="1134" w:right="1417" w:bottom="1417" w:left="1417" w:header="708" w:footer="708" w:gutter="0"/>
    </w:sectPr>

  </w:body>
</w:document>';

        $zip->addFromString('word/document.xml', $docXml);
        $zip->close();

        return $tempFile;
    }
}
