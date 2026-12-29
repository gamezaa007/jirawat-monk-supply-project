# คู่มือทำ Dashboard ใน Power BI — ร้านจิรวัสสังฆภัณฑ์ โคราช (วิชา 1101033)

> ไฟล์ใน `data/` สร้างจากคำตอบ Google Form 117 ชุด (23-29 ธ.ค. 2569) ไม่นับคำตอบทดลอง 1 ชุด
> คอลัมน์ `batch_24dec` บอกว่าคำตอบอยู่ในชุดวันที่ 24 ธ.ค. เวลา 13:38-14:03 น. (36 ชุด) หรือไม่ ใช้เทียบผลแบบรวมและไม่รวมชุดนี้ ให้ตรงกับหมายเหตุในหน้ารายงานบนเว็บ

## เปิด Dashboard ที่ทำไว้แล้ว
ดับเบิลคลิกไฟล์ `07_Dashboard_PowerBI\Dashboard_Jirawat.pbip` แล้วกด **Refresh** มี 4 หน้า ตามส่วนที่ 1-4 ของแบบสอบถาม
ไฟล์อ่านข้อมูลจาก `C:\Users\setth\OneDrive\Desktop\Proj\07_Dashboard_PowerBI\data\` ถ้าเปิดในเครื่องอื่น ให้ไปที่ Transform data > เลือกแต่ละตาราง > กดฟันเฟืองข้าง Source แล้วเลือกไฟล์ในโฟลเดอร์ data ของเครื่องนั้น
หัวข้อด้านล่างเป็นวิธีทำเองตั้งแต่ต้น

## 0. ติดตั้ง Power BI Desktop (ฟรี)
เปิด PowerShell แล้ววาง:
```powershell
winget install --id Microsoft.PowerBI -e
```
หรือเปิด Microsoft Store ค้นหา "Power BI Desktop" แล้วกด Get

## 1. โหลดข้อมูล
1. เปิด Power BI Desktop > **Get data > Text/CSV**
2. เลือกไฟล์ใน `07_Dashboard_PowerBI\data\` ทีละไฟล์: `Respondents.csv`, `Satisfaction.csv`, `OptionOrder.csv`, `ScoreLevels.csv`
3. หน้าต่าง preview: File Origin = **65001: Unicode (UTF-8)** > กด **Load**

## 2. ความสัมพันธ์ (Model view)
- `Respondents[id]` 1 ── * `Satisfaction[id]`
- `ScoreLevels[score]` 1 ── * `Satisfaction[score]`
- Cross filter direction: Single (ค่าเริ่มต้น)

## 3. เรียงลำดับตัวเลือกให้ถูก (ไม่ให้เรียงตามตัวอักษร)
ใน Power Query (Transform data) ตาราง Respondents:
- ช่วงอายุ ความถี่ ค่าใช้จ่าย ฯลฯ ให้ Merge กับ `OptionOrder` (question + option) เพื่อดึง `option_order`
- หรือง่ายกว่า: ใน visual กด `...` > Sort axis > เลือกเรียงตามที่ต้องการ
- ตาราง Satisfaction: เลือกคอลัมน์ `item` > Column tools > **Sort by column = item_no**

## 4. Measures
Modeling > New measure > คัดลอกจากไฟล์ `measures.dax` ทีละอัน

## 5. หน้าตา Dashboard (แนะนำ 4 หน้า ตามส่วนที่ 1–4 ของแบบสอบถาม)
ธีม: View > Themes > เลือกโทนส้ม/ทอง (สีจีวร) เช่น `#C8781E`, `#8B4A12`, `#F3E3C3`

### หน้า 1 — ภาพรวม & ข้อมูลทั่วไป (ส่วนที่ 1)
| ตำแหน่ง | Visual | ข้อมูล |
|---|---|---|
| บนสุด | Text box ชื่อ "Dashboard ความพึงพอใจลูกค้า ร้านจิรวัสสังฆภัณฑ์ โคราช" + Card `[ป้ายแหล่งข้อมูล]` | |
| แถว KPI | Card x4 | `[จำนวนผู้ตอบ]`, `[ความพึงพอใจภาพรวมต่อร้าน]`, `[ร้อยละกลับมาซื้อซ้ำแน่นอน]`, `[ร้อยละแนะนำร้าน]` |
| ซ้าย | Donut | Legend = gender, Values = `[จำนวนผู้ตอบ]` |
| กลาง | Clustered column | X = age, Y = `[จำนวนผู้ตอบ]`, Legend = gender |
| ขวา | Bar | Y = occupation, X = `[จำนวนผู้ตอบ]` |
| ล่าง | Bar | income |
| Slicer | Dropdown | gender, age, batch_24dec (วางไว้ทุกหน้า: View > Sync slicers) |

### หน้า 2 — พฤติกรรมลูกค้า (ส่วนที่ 2)
- Bar: freq, product, purpose, spend, time (Values = `[จำนวนผู้ตอบ]`, แสดง Data label เป็น % ด้วย `[ร้อยละ]`)
- Donut: know, pay, repeat, recommend
- Bar: reason (เหตุผลหลักที่เลือกร้าน)
- Stacked bar 100%: Y = product, Legend = age → ดูว่าแต่ละวัยซื้ออะไร
- Matrix: Rows = purpose, Columns = spend, Values = `[จำนวนผู้ตอบ]` (เปิด Conditional formatting > Background color)

### หน้า 3 — ความพึงพอใจ (ส่วนที่ 3)
- Clustered bar: Y = Satisfaction[item], X = `[คะแนนเฉลี่ย]` (ตั้งแกน 1–5)
- Matrix: Rows = item, Values = `[คะแนนเฉลี่ย]`, `[ค่าเบี่ยงเบนมาตรฐาน]`, `[ระดับความพึงพอใจ]` (Conditional formatting > Data bars)
- 100% Stacked bar: Y = item, X = count of id, Legend = ScoreLevels[level] → สัดส่วนคนให้ 1–5
- Card x4 เทียบผลไม่นับชุด 24 ธ.ค.: measure ที่ลงท้ายว่า (ไม่นับชุด 24 ธ.ค.) ใน `measures.dax`
- Gauge: `[ความพึงพอใจภาพรวมต่อร้าน]` Min 1, Max 5, Target 4

### หน้า 4 — ข้อเสนอแนะ (ส่วนที่ 4)
- Table: want และ suggestion (Filter: is not blank)
- ส่วนใหญ่เว้นว่าง จึงใช้ตารางดีกว่า Word cloud
- Text box สรุปข้อค้นพบ 3–5 ข้อ เช่น ด้านที่ได้คะแนนต่ำสุด → ข้อเสนอแนะต่อร้าน

เกณฑ์แปลผลค่าเฉลี่ย (ใส่เป็น Text box): 4.21–5.00 มากที่สุด, 3.41–4.20 มาก, 2.61–3.40 ปานกลาง, 1.81–2.60 น้อย, 1.00–1.80 น้อยที่สุด

## 6. อัปเดตเมื่อมีคำตอบเพิ่ม
1. ดาวน์โหลดคำตอบจาก Google Form เป็น CSV (การตอบกลับ > เมนูจุดสามจุด > ดาวน์โหลดคำตอบ) แล้วบันทึกทับ `06_แบบสอบถาม\ข้อมูล\ผลแบบสอบถาม_GoogleForm_105ชุด.csv`
2. รัน:
   ```powershell
   python "06_แบบสอบถาม\สคริปต์\prep_powerbi_googleform.py"
   ```
3. เปิด Power BI > Home > **Refresh**

## 7. นำขึ้นเว็บ (เมนู "รายงาน")
- **Publish** (ต้องใช้บัญชี Microsoft ของมหาวิทยาลัย) > เปิดรายงานใน app.powerbi.com > File > Embed report > **Publish to web** > คัดลอกโค้ด `<iframe …>`
- ใน WordPress: หน้า "รายงาน" > เพิ่มบล็อก **Custom HTML** > วาง iframe
- ถ้าบัญชีไม่อนุญาต Publish to web: Export เป็น PDF/PNG (File > Export) แล้วอัปโหลดภาพลงหน้า "รายงาน" แทน
