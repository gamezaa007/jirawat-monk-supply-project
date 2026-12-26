# ใส่แผนผังเว็บไซต์ (sitemap.png) และตารางที่อยู่หน้า เป็นหัวข้อ 1.4 ใน Manual (หน้าแนวนอน ก่อนส่วนที่ 2)
# รัน: python add_sitemap.py Manual_jirawat.docx sitemap.png Manual_ใหม่.docx
import zipfile,re,sys
src,png,out=sys.argv[1:4]
z=zipfile.ZipFile(src); files={n:z.read(n) for n in z.namelist()}; z.close()
x=files['word/document.xml'].decode()
assert 'แผนผังเว็บไซต์' not in x
F='<w:rFonts w:ascii="TH SarabunPSK" w:hAnsi="TH SarabunPSK" w:cs="TH SarabunPSK" w:hint="cs"/>'
def run(t,b=False): return f'<w:r><w:rPr>{F}{"<w:b/><w:bCs/>" if b else ""}</w:rPr><w:t xml:space="preserve">{t}</w:t></w:r>'
def para2(t): return f'<w:p><w:pPr><w:pageBreakBefore/><w:rPr>{F}</w:rPr></w:pPr>{run(t)}</w:p>'
def para(t,style=None):
    ps=f'<w:pStyle w:val="{style}"/>' if style else ''
    return f'<w:p><w:pPr>{ps}<w:rPr>{F}</w:rPr></w:pPr>{run(t)}</w:p>'
body=re.search(r'<w:sectPr [^>]*>(?:(?!<w:sectPr).)*?</w:sectPr></w:body>',x,re.S).group(0)
footer=re.search(r'<w:footerReference[^>]*/>',body).group(0)
mar=re.search(r'<w:pgMar[^>]*/>',body).group(0)
portrait=f'<w:p><w:pPr><w:sectPr>{footer}<w:pgSz w:w="11906" w:h="16838"/>{mar}<w:cols w:space="720"/></w:sectPr></w:pPr></w:p>'
landscape=f'<w:p><w:pPr><w:sectPr>{footer}<w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/>{mar}<w:cols w:space="720"/></w:sectPr></w:pPr></w:p>'
cx=8100000; cy=int(cx*1493/2700)
draw=f'<w:p><w:pPr><w:pStyle w:val="Picture"/><w:jc w:val="center"/></w:pPr><w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0"><wp:extent cx="{cx}" cy="{cy}"/><wp:docPr id="501" name="Sitemap" descr="แผนผังเว็บไซต์ร้านจิรวัสสังฆภัณฑ์ โคราช"/><wp:cNvGraphicFramePr><a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/></wp:cNvGraphicFramePr><a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:nvPicPr><pic:cNvPr id="501" name="sitemap.png"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed="rIdSitemap"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="{cx}" cy="{cy}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>'
tblPr='<w:tblPr><w:tblW w:w="0" w:type="dxa"/><w:tblInd w:w="100" w:type="dxa"/><w:tblBorders><w:top w:val="single" w:sz="4" w:space="0" w:color="A6A6A6"/><w:left w:val="single" w:sz="4" w:space="0" w:color="A6A6A6"/><w:bottom w:val="single" w:sz="4" w:space="0" w:color="A6A6A6"/><w:right w:val="single" w:sz="4" w:space="0" w:color="A6A6A6"/><w:insideH w:val="single" w:sz="4" w:space="0" w:color="A6A6A6"/><w:insideV w:val="single" w:sz="4" w:space="0" w:color="A6A6A6"/></w:tblBorders><w:tblLayout w:type="fixed"/><w:tblCellMar><w:left w:w="100" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tblCellMar><w:tblLook w:val="04A0" w:firstRow="1" w:lastRow="0" w:firstColumn="1" w:lastColumn="0" w:noHBand="0" w:noVBand="1"/></w:tblPr>'
widths=[4570,5000,5000]
shd='<w:shd w:val="clear" w:color="auto" w:fill="F3E9D7"/>'
def tc(t,w,head): return f'<w:tc><w:tcPr><w:tcW w:w="{w}" w:type="dxa"/>{shd if head else ""}</w:tcPr><w:p><w:pPr><w:pStyle w:val="TableCell"/><w:rPr>{F}</w:rPr></w:pPr>{run(t,head)}</w:p></w:tc>'
data=[('หน้า / Page','ภาษาไทย','ภาษาอังกฤษ'),('หน้าแรก / Home','/','/en/'),('เกี่ยวกับร้าน / About Us','/about/','/en/about-us/'),('ผู้จัดทำเว็บไซต์ / Website Credits','/credits/','/en/website-credits/'),('สินค้าและบริการ / Products and Services','/products/','/en/our-products/'),('ข่าวสาร / News','/news/','/en/latest-news/'),('วิดีโอ / Shop Video','/video/','/en/shop-video/'),('รายงาน / Survey Report','/report/','/en/survey-report/'),('ติดต่อเรา / Contact Us','/contact/','/en/contact-us/')]
grid='<w:tblGrid>'+''.join(f'<w:gridCol w:w="{w}"/>' for w in widths)+'</w:tblGrid>'
tblPr2=re.sub(r'<w:tblW [^>]*/>',f'<w:tblW w:w="{sum(widths)}" w:type="dxa"/>',tblPr)
newtbl='<w:tbl>'+tblPr2+grid+''.join('<w:tr>'+('<w:trPr><w:cantSplit/><w:tblHeader/></w:trPr>' if k==0 else '<w:trPr><w:cantSplit/></w:trPr>')+''.join(tc(t,w,k==0) for t,w in zip(r,widths))+'</w:tr>' for k,r in enumerate(data))+'</w:tbl>'
block=(portrait+para('1.4 แผนผังเว็บไซต์ (Sitemap)','Heading2')
 +para('ใช้แผนผังนี้ดูว่าแต่ละเรื่องอยู่ในเมนูไหน เมนูหลักมี 7 หัวข้อ คือหน้าแรกและ 6 หัวข้อในภาพ หัวข้อที่มีเมนูย่อยจะเปิดเป็นแบบ pull-down ฉบับภาษาอังกฤษมีหน้าและเมนูเหมือนกันทุกหน้า สลับภาษาได้ด้วยปุ่ม TH | EN')
 +draw+para('ภาพที่ 5 แผนผังเว็บไซต์ร้านจิรวัสสังฆภัณฑ์ โคราช (ภาษาไทยและภาษาอังกฤษ)','Caption')
 +para2('ที่อยู่ของแต่ละหน้า ให้ต่อท้ายที่อยู่หลักของเว็บไซต์ เช่น [URL บนเซิร์ฟเวอร์ของมหาวิทยาลัย]/products/')
 +newtbl+landscape)
# หัวข้อ Heading1 ของส่วนที่ 2 (ข้อความอาจถูกแบ่งหลาย run)
anchor=None
for m in re.finditer(r'<w:p[ >].*?</w:p>',x,re.S):
    if 'w:val="Heading1"' in m.group(0) and ''.join(re.findall(r'<w:t[^>]*>([^<]*)',m.group(0))).startswith('ส่วนที่ 2'):
        anchor=m.start(); break
assert anchor is not None
x=x[:anchor]+block+x[anchor:]
files['word/document.xml']=x.encode()
files['word/_rels/document.xml.rels']=files['word/_rels/document.xml.rels'].decode().replace('</Relationships>','<Relationship Id="rIdSitemap" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/sitemap.png"/></Relationships>').encode()
ct=files['[Content_Types].xml'].decode()
if 'Extension="png"' not in ct: ct=ct.replace('<Default ','<Default Extension="png" ContentType="image/png"/><Default ',1)
files['[Content_Types].xml']=ct.encode()
files['word/media/sitemap.png']=open(png,'rb').read()
with zipfile.ZipFile(out,'w',zipfile.ZIP_DEFLATED) as o:
    for n,d in files.items(): o.writestr(n,d)
print('ok')
