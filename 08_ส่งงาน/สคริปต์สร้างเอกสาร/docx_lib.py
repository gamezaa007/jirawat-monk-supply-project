"""ตัวช่วยสร้างไฟล์ .docx ภาษาไทยแบบง่าย ใช้ไลบรารีมาตรฐานของ Python เท่านั้น"""
import struct, zipfile
from xml.sax.saxutils import escape
FONT = 'Cordia New'
NS = 'xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"'
W = 9638  # ความกว้างเนื้อหา A4 ขอบ 2 ซม. (หน่วย 1/20 pt)

def jpg_size(b):
    i = 2
    while True:
        m, n = b[i + 1], struct.unpack('>H', b[i + 2:i + 4])[0]
        if 0xC0 <= m <= 0xC3:
            h, w = struct.unpack('>HH', b[i + 5:i + 9]); return w, h
        i += 2 + n

def run(t, bold=False, mark=False, size=None):
    p = ('<w:b/><w:bCs/>' if bold else '') + (f'<w:sz w:val="{size*2}"/><w:szCs w:val="{size*2}"/>' if size else '') + ('<w:highlight w:val="yellow"/>' if mark else '')
    return f'<w:r><w:rPr>{p}</w:rPr><w:t xml:space="preserve">{escape(t)}</w:t></w:r>'

def rich(t, size=None):
    """**ตัวหนา** และ [[ข้อความที่ต้องเติม]] (ไฮไลต์เหลือง)"""
    out = ''
    for i, a in enumerate(t.split('**')):
        while '[[' in a:
            x, a = a.split('[[', 1); m, a = a.split(']]', 1)
            out += (run(x, i % 2, False, size) if x else '') + run('[' + m + ']', i % 2, True, size)
        if a: out += run(a, bool(i % 2), False, size)
    return out

class Doc:
    def __init__(s, title): s.b, s.img, s.title = [], [], title
    def p(s, t, style=None, align=None, extra='', size=None):
        s.b.append(f'<w:p><w:pPr>{f"<w:pStyle w:val=%s/>" % (chr(34)+style+chr(34)) if style else ""}{extra}{f"<w:jc w:val=%s/>" % (chr(34)+align+chr(34)) if align else ""}</w:pPr>{rich(t, size)}</w:p>')
    def h1(s, t): s.p(t, 'Heading1')
    def h2(s, t): s.p(t, 'Heading2')
    def title_(s, t): s.p(t, 'Title')
    def bullets(s, items): [s.p(t, 'List', extra='<w:numPr><w:ilvl w:val="0"/><w:numId w:val="1"/></w:numPr>') for t in items]
    def steps(s, items):
        s.n = getattr(s, 'n', 1) + 1
        [s.p(t, 'List', extra=f'<w:numPr><w:ilvl w:val="0"/><w:numId w:val="{s.n}"/></w:numPr>') for t in items]
    def br(s): s.b.append('<w:p><w:r><w:br w:type="page"/></w:r></w:p>')
    def pic(s, path, cm, caption=None, _inline=False):
        d = open(path, 'rb').read(); w, h = jpg_size(d); s.img.append(d); n = len(s.img)
        cx = int(cm * 360000); cy = int(cx * h / w)
        x = f'<w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0"><wp:extent cx="{cx}" cy="{cy}"/><wp:docPr id="{n}" name="img{n}" descr="{escape(caption or "", {chr(34): ""})}"/><a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:pic><pic:nvPicPr><pic:cNvPr id="{n}" name="img{n}"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed="rImg{n}"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="{cx}" cy="{cy}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:ln w="6350"><a:solidFill><a:srgbClr val="BFBFBF"/></a:solidFill></a:ln></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r>'
        if _inline: return x
        s.b.append(f'<w:p><w:pPr><w:pStyle w:val="Picture"/></w:pPr>{x}</w:p>')
        if caption: s.p(caption, 'Caption')
    def pics(s, items, caption):
        s.b.append('<w:p><w:pPr><w:pStyle w:val="Picture"/></w:pPr>' + run('  ').join(s.pic(p, cm, _inline=True) for p, cm in items) + '</w:p>'); s.p(caption, 'Caption')
    def table(s, rows, widths, head=True, height=0):
        k = W / sum(widths); ws = [int(x * k) for x in widths]
        t = f'<w:tbl><w:tblPr><w:tblW w:w="{sum(ws)}" w:type="dxa"/><w:tblBorders>' + ''.join(f'<w:{e} w:val="single" w:sz="4" w:space="0" w:color="A6A6A6"/>' for e in ('top', 'left', 'bottom', 'right', 'insideH', 'insideV')) + '</w:tblBorders><w:tblLayout w:type="fixed"/><w:tblCellMar><w:left w:w="100" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tblCellMar></w:tblPr><w:tblGrid>' + ''.join(f'<w:gridCol w:w="{x}"/>' for x in ws) + '</w:tblGrid>'
        for r, row in enumerate(rows):
            hd = head and r == 0
            t += '<w:tr><w:trPr><w:cantSplit/>' + (f'<w:trHeight w:val="{height}"/>' if height and not hd else '') + ('<w:tblHeader/>' if hd else '') + '</w:trPr>'
            for c, x in zip(row, ws):
                t += f'<w:tc><w:tcPr><w:tcW w:w="{x}" w:type="dxa"/>' + ('<w:shd w:val="clear" w:color="auto" w:fill="F3E9D7"/>' if hd else '') + f'</w:tcPr><w:p><w:pPr><w:pStyle w:val="Cell"/></w:pPr>{rich("**"+c+"**" if hd else c)}</w:p></w:tc>'
            t += '</w:tr>'
        s.b.append(t + '</w:tbl>'); s.p('', 'Cell')
    def box(s, t): s.p(t, 'Box')
    def save(s, path):
        f = f'<w:rFonts w:ascii="{FONT}" w:hAnsi="{FONT}" w:cs="{FONT}" w:eastAsia="{FONT}"/>'
        def st(i, name, ppr='', rpr='', based='Normal'): return f'<w:style w:type="paragraph" w:styleId="{i}"><w:name w:val="{name}"/>' + (f'<w:basedOn w:val="{based}"/>' if i != 'Normal' else '') + f'<w:qFormat/><w:pPr>{ppr}</w:pPr><w:rPr>{rpr}</w:rPr></w:style>'
        z = lambda n: f'<w:sz w:val="{n*2}"/><w:szCs w:val="{n*2}"/>'
        b = '<w:b/><w:bCs/>'
        styles = f'<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:styles {NS}><w:docDefaults><w:rPrDefault><w:rPr>{f}{z(16)}<w:lang w:val="en-US" w:bidi="th-TH"/></w:rPr></w:rPrDefault><w:pPrDefault><w:pPr><w:spacing w:after="80"/></w:pPr></w:pPrDefault></w:docDefaults>' + st('Normal', 'Normal') + st('Title', 'Title', '<w:keepNext/><w:spacing w:after="160"/><w:jc w:val="center"/>', b + z(22)) + st('Heading1', 'heading 1', '<w:keepNext/><w:spacing w:before="200" w:after="60"/><w:outlineLvl w:val="0"/>', b + '<w:color w:val="7A2416"/>' + z(18)) + st('Heading2', 'heading 2', '<w:keepNext/><w:spacing w:before="120" w:after="40"/><w:outlineLvl w:val="1"/>', b + z(16)) + st('List', 'List Paragraph', '<w:spacing w:after="20"/>') + st('Cell', 'Table Cell', '<w:spacing w:after="0"/>', z(15)) + st('Picture', 'Picture', '<w:keepNext/><w:spacing w:before="60" w:after="20"/><w:jc w:val="center"/>') + st('Caption', 'caption', '<w:spacing w:after="80"/><w:jc w:val="center"/>', z(14)) + st('Box', 'Note Box', '<w:pBdr>' + ''.join(f'<w:{e} w:val="single" w:sz="8" w:space="6" w:color="D9821E"/>' for e in ('top', 'left', 'bottom', 'right')) + '</w:pBdr><w:shd w:val="clear" w:color="auto" w:fill="FFF4DE"/><w:ind w:left="140" w:right="140"/>', z(15)) + '</w:styles>'
        ind = '<w:pPr><w:ind w:left="567" w:hanging="340"/></w:pPr>'
        last = getattr(s, 'n', 1)
        num = f'<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:numbering {NS}><w:abstractNum w:abstractNumId="0"><w:lvl w:ilvl="0"><w:start w:val="1"/><w:numFmt w:val="bullet"/><w:lvlText w:val="•"/>{ind}</w:lvl></w:abstractNum><w:abstractNum w:abstractNumId="1"><w:lvl w:ilvl="0"><w:start w:val="1"/><w:numFmt w:val="decimal"/><w:lvlText w:val="%1."/>{ind}</w:lvl></w:abstractNum><w:num w:numId="1"><w:abstractNumId w:val="0"/></w:num>' + ''.join(f'<w:num w:numId="{i}"><w:abstractNumId w:val="1"/><w:lvlOverride w:ilvl="0"><w:startOverride w:val="1"/></w:lvlOverride></w:num>' for i in range(2, last + 1)) + '</w:numbering>'
        foot = f'<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:ftr {NS}><w:p><w:pPr><w:jc w:val="center"/></w:pPr>' + run(s.title + '  |  หน้า ', size=13) + '<w:r><w:fldChar w:fldCharType="begin"/></w:r><w:r><w:instrText xml:space="preserve"> PAGE </w:instrText></w:r><w:r><w:fldChar w:fldCharType="separate"/></w:r><w:r><w:t>1</w:t></w:r><w:r><w:fldChar w:fldCharType="end"/></w:r></w:p></w:ftr>'
        doc = f'<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:document {NS}><w:body>{"".join(s.b)}<w:sectPr><w:footerReference w:type="default" r:id="rFoot"/><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134" w:header="567" w:footer="450" w:gutter="0"/></w:sectPr></w:body></w:document>'
        R = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships'
        rel = lambda body: f'<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">{body}</Relationships>'
        CT = 'application/vnd.openxmlformats-officedocument.wordprocessingml.'
        with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED) as o:
            o.writestr('[Content_Types].xml', f'<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Default Extension="jpg" ContentType="image/jpeg"/>' + ''.join(f'<Override PartName="/word/{a}.xml" ContentType="{CT}{c}+xml"/>' for a, c in (('document', 'document.main'), ('styles', 'styles'), ('numbering', 'numbering'), ('footer1', 'footer'))) + '</Types>')
            o.writestr('_rels/.rels', rel(f'<Relationship Id="r1" Type="{R}/officeDocument" Target="word/document.xml"/>'))
            o.writestr('word/_rels/document.xml.rels', rel(''.join(f'<Relationship Id="{i}" Type="{R}/{t}" Target="{g}"/>' for i, t, g in [('rSty', 'styles', 'styles.xml'), ('rNum', 'numbering', 'numbering.xml'), ('rFoot', 'footer', 'footer1.xml')] + [(f'rImg{n+1}', 'image', f'media/image{n+1}.jpg') for n in range(len(s.img))])))
            for n, x in (('document', doc), ('styles', styles), ('numbering', num), ('footer1', foot)): o.writestr(f'word/{n}.xml', x)
            for n, d in enumerate(s.img): o.writestr(f'word/media/image{n+1}.jpg', d)
