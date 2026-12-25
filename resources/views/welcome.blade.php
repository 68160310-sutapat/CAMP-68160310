<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Profile</title>
  <style>
    :root {
      --bg: #0b1020;
      --surface: #131b33;
      --text: #f3f6ff;
      --muted: #a6b1d0;
      --accent: #6c8cff;
      --accent-2: #38e8c6;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: system-ui, -apple-system, "Noto Sans Thai", sans-serif;
      background: radial-gradient(circle at top right, #1b2852, var(--bg) 55%);
      color: var(--text);
      line-height: 1.6;
      min-height: 100vh;
    }
    .container { max-width: 1080px; margin: 0 auto; padding: 0 24px; }
    header {
      display: flex; justify-content: space-between; align-items: center;
      padding: 24px 0;
    }
    .logo { font-weight: 700; font-size: 1.25rem; letter-spacing: 0.5px; }
    nav a {
      color: var(--muted); text-decoration: none; margin-left: 24px; font-size: 0.95rem;
    }
    nav a:hover { color: var(--text); }
    .hero {
      padding: 72px 0 56px;
      display: grid; gap: 20px; max-width: 720px;
    }
    .badge {
      display: inline-block; width: fit-content; padding: 6px 14px;
      border-radius: 999px; font-size: 0.85rem;
      background: rgba(108, 140, 255, 0.16); color: #b7c8ff;
      border: 1px solid rgba(108, 140, 255, 0.35);
    }
    h1 { font-size: clamp(2.1rem, 5vw, 3.4rem); line-height: 1.15; }
    h1 span {
      background: linear-gradient(90deg, var(--accent), var(--accent-2));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .hero p { color: var(--muted); font-size: 1.05rem; }
    .actions { display: flex; gap: 14px; flex-wrap: wrap; margin-top: 8px; }
    .btn {
      padding: 12px 22px; border-radius: 12px; text-decoration: none;
      font-weight: 600; transition: transform 0.15s ease, opacity 0.15s ease;
    }
    .btn:hover { transform: translateY(-2px); }
    .btn-primary {
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      color: #081020;
    }
    .btn-ghost {
      border: 1px solid rgba(255, 255, 255, 0.18); color: var(--text);
    }
    .grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px; padding: 24px 0 80px;
    }
    .card {
      background: rgba(19, 27, 51, 0.85);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 18px; padding: 24px;
    }
    .card h3 { margin-bottom: 8px; font-size: 1.1rem; }
    .card p { color: var(--muted); font-size: 0.95rem; }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="logo">My Profile</div>
    </header>

    <section class="hero">
      <h1><span>My Profile</span></h1>
      <p>โครงสร้างสะอาด อ่านง่ายทั้งบนมือถือและเดสก์ท็อป เหมาะสำหรับหน้าเปิดตัวสินค้า พอร์ตโฟลิโอ หรือทดลองจัดเลย์เอาต์</p>
      <div class="actions">
        <a class="btn btn-primary" href="#contact">เริ่มต้นใช้งาน</a>
        <a class="btn btn-ghost" href="#features">ดูรายละเอียด</a>
      </div>
    </section>

    <section id="features" class="grid">
      <article class="card">
        <h3>โหลดไว ไม่พึ่งไลบรารีหนัก</h3>
        <p>ใช้ CSS Variables และ Grid มาตรฐาน ปรับสีหรือระยะห่างได้ทันที</p>
      </article>
      <article class="card">
        <h3>รองรับทุกหน้าจอ</h3>
        <p>คอลัมน์ปรับจำนวนอัตโนมัติตามความกว้างจอโดยไม่ต้องเขียน Media Query ซ้ำ</p>
      </article>
      <article class="card">
        <h3>ต่อยอดง่าย</h3>
        <p>แยกส่วน Header, Hero และ Cards ชัดเจน พร้อมเพิ่มฟอร์มหรือ JS ได้สะดวก</p>
      </article>
    </section>
  </div>
</body>
</html>
