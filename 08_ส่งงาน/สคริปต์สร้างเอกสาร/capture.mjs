// ถ่ายภาพหน้าจอทุกหน้าของเว็บด้วย Microsoft Edge (ไม่ต้องติดตั้งอะไรเพิ่ม)
// รัน: node capture.mjs <โฟลเดอร์ที่จะเก็บภาพ>   (ต้องเปิด Laragon ไว้ก่อน)
import { spawn } from 'node:child_process';
import { mkdirSync, writeFileSync, mkdtempSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join, resolve } from 'node:path';
const OUT = resolve(process.argv[2] || 'shots'), BASE = 'http://localhost/jirawat/', PORT = 9333;
mkdirSync(OUT, { recursive: true });
const edge = spawn('C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe', ['--headless=new', '--disable-gpu', '--no-first-run', '--hide-scrollbars', `--remote-debugging-port=${PORT}`, `--user-data-dir=${mkdtempSync(join(tmpdir(), 'jwshot-'))}`, 'about:blank'], { stdio: 'ignore' });
const sleep = ms => new Promise(r => setTimeout(r, ms));
let tab;
for (let i = 0; i < 40 && !tab; i++) { await sleep(500); try { tab = (await (await fetch(`http://127.0.0.1:${PORT}/json`)).json()).find(t => t.type === 'page'); } catch {} }
const ws = new WebSocket(tab.webSocketDebuggerUrl); await new Promise(r => { ws.onopen = r; });
let n = 0; const wait = new Map();
ws.onmessage = e => { const m = JSON.parse(e.data); if (wait.has(m.id)) { wait.get(m.id)(m.result); wait.delete(m.id); } };
const send = (method, params = {}) => new Promise(r => { wait.set(++n, r); ws.send(JSON.stringify({ id: n, method, params })); });
const js = async expression => (await send('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true })).result?.value;
const size = (width, height, mobile = false) => send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: mobile ? 2 : 1, mobile });
// to = ตัวเลือก CSS ของส่วนที่จะเลื่อนไป, act = คำสั่งก่อนถ่าย
const ONLY = process.argv[3] ? new RegExp(process.argv[3]) : null; // ใส่ชื่อภาพเพื่อถ่ายเฉพาะภาพนั้น
async function shot(name, path, to = '', act = '') {
  if (ONLY && !ONLY.test(name)) return;
  await send('Page.navigate', { url: BASE + path }); await sleep(2500);
  // เลื่อนทั้งหน้าหนึ่งรอบให้ภาพที่โหลดช้าโหลดครบ
  await js(`(async()=>{for(let y=0;y<document.body.scrollHeight;y+=700){scrollTo({top:y,behavior:'instant'});await new Promise(r=>setTimeout(r,120))}scrollTo({top:0,behavior:'instant'})})()`);
  if (to) await js(`(()=>{const e=document.querySelector(${JSON.stringify(to)});scrollTo({top:e.getBoundingClientRect().top+scrollY-110,behavior:'instant'})})()`);
  if (act) await js(act);
  await sleep(/contact/.test(path) ? 4000 : 1200);
  // วิดีโอ: ข้ามไปวินาทีที่ 5 เพื่อให้เห็นภาพ
  await js(`(async()=>{const v=document.querySelector('video');if(!v)return;v.muted=true;v.currentTime=5;await new Promise(r=>{v.onseeked=r;setTimeout(r,9000)})})()`);
  const r = await send('Page.captureScreenshot', { format: 'jpeg', quality: 86 });
  writeFileSync(join(OUT, name + '.jpg'), Buffer.from(r.data, 'base64'));
  console.log(name, await js('document.title'));
}
await size(1366, 940);
const pages = [['01-home', '', 'en/'], ['02-about', 'about/', 'en/about-us/'], ['03-products', 'products/', 'en/our-products/'], ['04-news', 'news/', 'en/latest-news/'], ['05-video', 'video/', 'en/shop-video/'], ['06-report', 'report/', 'en/survey-report/'], ['07-contact', 'contact/', 'en/contact-us/'], ['08-credits', 'credits/', 'en/website-credits/'],
  ['09-news-launch', 'website-launch/', 'en/new-bilingual-website/'], ['10-news-days', 'buddhist-days-2570/', 'en/buddhist-holy-days-2027/'], ['11-news-sangkhathan', 'sangkhathan-guide/', 'en/sanghadana-guide/'], ['12-news-requisites', 'eight-requisites/', 'en/the-eight-requisites/'], ['13-news-kathin', 'kathin-pha-pa/', 'en/kathina-and-pha-pa/']];
for (const [f, th, en] of pages) { await shot(f + '-th', th); await shot(f + '-en', en); }
await shot('20-menu', '', '', `[...document.querySelectorAll('.wp-block-navigation-submenu__toggle')].find(b=>b.ariaLabel.startsWith('สินค้า')).click()`);
await shot('21-about-interview', 'about/', '#interview');
await shot('22-about-contact', 'about/', '#business-contact');
await shot('23-products-list', 'products/', '#price-list');
await shot('24-cart', 'products/', '#price-list', `(()=>{const b=document.querySelectorAll('.jw-shop-cat:not([hidden]) .jw-add');b[0].click();b[1].click();b[1].click();document.querySelector('.jw-cart-open').click()})()`);
await shot('25-services', 'products/', '#services');
await shot('26-map', 'contact/', '#map');
await shot('27-social', 'contact/', '#social');
await size(390, 844, true);
await js('localStorage.clear()');
await shot('30-mobile-home', ''); await shot('31-mobile-products', 'products/', '#price-list'); await shot('32-mobile-contact', 'contact/');
await send('Browser.close'); edge.kill(); process.exit(0);
