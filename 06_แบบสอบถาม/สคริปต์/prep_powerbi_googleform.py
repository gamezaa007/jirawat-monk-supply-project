# -*- coding: utf-8 -*-
"""สร้างตาราง Power BI จากไฟล์คำตอบ Google Form
วิธีใช้:  python prep_powerbi_googleform.py
อ่าน 06_แบบสอบถาม/ข้อมูล/ผลแบบสอบถาม_GoogleForm_118ชุด.csv
เขียน 07_Dashboard_PowerBI/data/ (Respondents, Satisfaction, OptionOrder, ScoreLevels)
ตัดคำตอบที่เขียนว่า "ทดสอบ" และคงเวลาส่งตามจริง
คอลัมน์ batch_24dec = "ใช่" สำหรับคำตอบวันที่ 24 ธ.ค. 2569 เวลา 13:38-14:03 น. (ดูหมายเหตุข้อมูลในหน้ารายงาน)
"""
import csv, json, pathlib, re, datetime
ROOT = pathlib.Path(__file__).resolve().parents[2]
SRC = ROOT / "06_แบบสอบถาม" / "ข้อมูล" / "ผลแบบสอบถาม_GoogleForm_118ชุด.csv"
SCHEMA = ROOT / "03_เว็บไซต์_WordPress" / "ปลั๊กอิน" / "jirawat-site-setup" / "assets" / "survey_schema.json"
OUT = ROOT / "07_Dashboard_PowerBI" / "data"
OUT.mkdir(parents=True, exist_ok=True)

KEYS = ["gender", "age", "occupation", "income", "freq", "product", "purpose", "spend",
        "know", "reason", "pay", "time", "repeat", "recommend"]
ITEMS = ["ความหลากหลายของสินค้า", "ราคา", "คุณภาพสินค้า", "ความสุภาพของพนักงาน", "การให้คำแนะนำ",
         "ความรวดเร็ว", "การจัดวางสินค้า", "ความสะอาดและบรรยากาศ", "ที่ตั้งและที่จอดรถ", "ความสะดวกการชำระเงิน"]
EMPTY = {"", "-", "ไม่มี", "ไม้มี", "ไม่มีค่ะ", "ไม่มีครับ", "ไม่มีที่อยากให้เพิ่ม"}


def when(s):
    m = re.match(r"(\d+)/(\d+)/(\d+) (\d+):(\d+):(\d+) (AM|PM)", s)
    y, mo, d, h, mi, se, ap = m.groups()
    h = int(h) % 12 + (12 if ap == "PM" else 0)
    return datetime.datetime(int(y) - 543, int(mo), int(d), h, int(mi), int(se))


def write(name, header, rows):
    with open(OUT / name, "w", newline="", encoding="utf-8-sig") as f:
        w = csv.writer(f); w.writerow(header); w.writerows(rows)


rows = [r for r in list(csv.reader(open(SRC, encoding="utf-8")))[1:] if "ทดสอบ" not in "".join(r)]
resp, sat = [], []
for i, r in enumerate(rows, 1):
    t = when(r[0])
    batch = "ใช่" if (t.date() == datetime.date(2026, 12, 24) and datetime.time(13, 38) <= t.time() <= datetime.time(14, 3, 59)) else "ไม่ใช่"
    want = "" if r[26].strip() in EMPTY else r[26].strip()
    sug = "" if r[27].strip() in EMPTY else r[27].strip()
    resp.append([i, t.strftime("%Y-%m-%d %H:%M:%S"), t.strftime("%Y-%m-%d")] + r[1:15] + [int(r[25]), want, sug, "Google Form", batch])
    for j, name in enumerate(ITEMS):
        sat.append([i, j + 1, name, int(r[15 + j])])
write("Respondents.csv", ["id", "submitted", "date"] + KEYS + ["overall", "want", "suggestion", "data_source", "batch_24dec"], resp)
write("Satisfaction.csv", ["id", "item_no", "item", "score"], sat)

schema = json.load(open(SCHEMA, encoding="utf-8"))
opt = []
for sec in ("p1", "p2"):
    for k, label, options in schema[sec]:
        opt += [[k, label, o, n] for n, o in enumerate(options, 1)]
write("OptionOrder.csv", ["question", "question_label", "option", "option_order"], opt)
write("ScoreLevels.csv", ["score", "level"], [[5, "พึงพอใจมากที่สุด"], [4, "พึงพอใจมาก"], [3, "พึงพอใจปานกลาง"], [2, "พึงพอใจน้อย"], [1, "พึงพอใจน้อยที่สุด"]])
print(len(resp), "คน", sum(x[-1] == "ใช่" for x in resp), "อยู่ในชุดวันที่ 24 ธ.ค.")
