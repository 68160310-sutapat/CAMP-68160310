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
      line-height: 1.5;
      min-height: 100vh;
      font-size: 16px;
    }
    .container { max-width: 1080px; margin: 0 auto; padding: 0 24px; justify-content: center; align-items: center; }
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
      display: grid; gap: 20px; max-width: 1080px;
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
      width: 620px;
      border-radius: 18px; padding: 15px;
    }
    .card h3 { margin-bottom: 8px; font-size: 1.1rem; }
    .card p { color: var(--muted); font-size: 0.95rem; }
    input, select, textarea {
      width: 300px;
      padding: 5px 5px;
      font-size: 0.95rem;
      font-family: inherit;
      color: var(--text);
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 12px;
      outline: none;
      transition: border-color 0.15s, box-shadow 0.15s;
    }
    button {
      padding: 10px 20px;
      font-size: 16px;
      font-family: inherit;
      color: var(--text);
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: transform 0.15s ease, opacity 0.15s ease;
    }
  </style>
</head>
<body>
<div style="display: flex; justify-content: center; align-items: center;">
    <section class="hero">
        <h1><span>My Form</span></h1>
    <form>
        <label for="fname">First name:</label>
        <label for="lname"style="padding-left: 250px">Last name:</label>
        <br>
        <input type="text" id="fname" name="fname" placeholder="First name">&emsp;
        <input type="text" id="lname" name="lname" placeholder="Last name">
        <br><br>
        <label for="birthdate">Birth Date: </label>
        <label for="age" style="padding-left: 250px">Age:</label>
        <br>
        <input type="datetime-local" id="birthdate" name="birthdate" style="color: #868686">&emsp;
        <input type="number" id="age" name="age" placeholder="Age">
        <br><br>
        <label for="username">Username:</label>
        <br>
        <input type="text" style="width: 620px" id="username" name="username" placeholder="Username">
        <br><br>
        <label for="pass">Password:</label>
        <br>
        <input type="password" id="pass" name="password" placeholder="Password">
        <br><br>
        <article class="card">
            <p style="color: #ffffff;">Gender:</p>
            <input type="radio" id="male" name="gender" value="male" style="width: 50px">
            <label for="male">male</label>
            <input type="radio" id="female" name="gender" value="female" style="width: 50px">
            <label for="female">female</label>
            <input type="radio" id="Not specified" name="gender" value="Not specified" style="width: 50px">
            <label for="Not specified">Not specified</label>
        </article>
        <br>
        <label for="myImage">Image:</label>
        <br>
        <input type="file" id="myImage" name="myImage">
        <br><br>
        <label for="address">Address:</label>
        <br>
        <textarea name="address_note" rows="5" placeholder="Address"></textarea>
        <br><br>
        <article class="card">
            <p style="color: #ffffff;">Option:</p>
            <input type="checkbox" id="option1" name="option1" value="option1" Style="width: 50px">
            <label for="option1"> option 1</label>
            <br>
            <input type="checkbox" id="option2" name="option2" value="option2" Style="width: 50px">
            <label for="option2"> option 2</label>
            <br>
            <input type="checkbox" id="option3" name="option3" value="option3" Style="width: 50px">
            <label for="option3"> option 3</label>
        </article>
        <br>
        <p style="color: #ffffff;">Fav color:</p>
        <select id="color" name="color" size="1" style="background: rgba(19, 27, 51, 0.85); color: #ffffff;">
            <option value="red">Red</option>
            <option value="blue">Blue</option>
            <option value="green">Green</option>
            <option value="yellow">Yellow</option>
        </select>
        <br><br>
        <input type="checkbox" id="agree" name="agree" value="agree" Style="width: 50px">
        <label for="agree"> I agree to the terms and conditions</label>
        <br><br>
        <button type="reset" style="background: #a6b1d0;">Reset</button>&emsp;
        <button type="submit">Submit</button>
    </form>
</div>
</body>
</html>
