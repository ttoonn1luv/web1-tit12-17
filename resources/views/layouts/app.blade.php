<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'การ์ดอวยพรปีใหม่ 2570')</title>
    <style>
        body {
            font-family: sans-serif;
            background: radial-gradient(circle at top, #1b4332 0%, #081c15 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            position: relative;
            overflow: hidden;
        }

        /* เอฟเฟกต์หิมะตกทั้ง 2 หน้า */
        .snowflake {
            position: fixed;
            top: -10%;
            color: #ffffff;
            user-select: none;
            pointer-events: none;
            z-index: 1;
            animation: fall linear infinite, sway ease-in-out infinite alternate;
        }
        @keyframes fall {
            0% { top: -10%; }
            100% { top: 110%; }
        }
        @keyframes sway {
            0% { transform: translateX(-15px) rotate(0deg); }
            100% { transform: translateX(15px) rotate(180deg); }
        }

        /* แอนิเมชันกล่องเด้งขึ้นมา + ขอบไฟทองกระพริบ */
        @keyframes cardPopIn {
            0% { opacity: 0; transform: scale(0.85) translateY(30px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes goldGlow {
            0%, 100% { box-shadow: 0 12px 30px rgba(0,0,0,0.5), 0 0 15px rgba(212, 175, 55, 0.4); }
            50% { box-shadow: 0 15px 35px rgba(0,0,0,0.6), 0 0 32px rgba(255, 215, 0, 0.95); }
        }
        @keyframes bounceIcon {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-6px) scale(1.05); }
        }

        /* กล่องฟอร์ม (หน้าแรก) และกล่องการ์ด (หน้าที่สอง) */
        .card, form {
            background: #fffdf9;
            padding: 35px 40px;
            border-radius: 18px;
            max-width: 420px;
            width: 90%;
            border: 4px solid #c1121f;
            outline: 3px dashed #d4af37;
            outline-offset: -10px;
            box-sizing: border-box;
            position: relative;
            z-index: 10;
            animation: cardPopIn 0.8s cubic-bezier(0.22, 1, 0.36, 1), goldGlow 3s infinite ease-in-out;
            transition: transform 0.3s ease;
        }
        .card:hover, form:hover {
            transform: translateY(-5px);
        }

        /* ไอคอนคริสต์มาสดุ๊กดิ๊กด้านบนทั้งหน้าฟอร์มและหน้าการ์ด */
        form::before {
            content: "🎅 🎄 🦌";
            display: block;
            text-align: center;
            font-size: 28px;
            margin-bottom: 8px;
            animation: bounceIcon 2s infinite ease-in-out;
        }
        .card {
            text-align: center;
        }
        .card::before {
            content: "🎄 ✨ 🎁 ✨ 🎄";
            display: block;
            font-size: 26px;
            margin-bottom: 10px;
            animation: bounceIcon 2s infinite ease-in-out;
        }

        h1 {
            color: #c1121f;
            text-align: center;
            margin-top: 0;
        }
        h2 {
            color: #1b4332;
            border-bottom: 2px dashed #d4af37;
            display: inline-block;
            padding-bottom: 5px;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            color: #1b4332;
        }

        /* ช่องกรอกข้อมูลขยับขยายนิดๆ ตอนคลิกพิมพ์ */
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1.5px solid #a3b18a;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.25s ease;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #c1121f;
            box-shadow: 0 0 10px rgba(193, 18, 31, 0.35);
            transform: scale(1.02);
        }

        /* แสงวิบวับวิ่งผ่านปุ่มกด */
        @keyframes shine {
            0% { left: -100%; }
            20% { left: 100%; }
            100% { left: 100%; }
        }
        button, .card a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background: linear-gradient(90deg, #c1121f 0%, #9b0e18 100%);
            color: #ffffff;
            border: 2px solid #d4af37;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, background 0.3s;
        }
        button::after, .card a::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            animation: shine 3.5s infinite;
        }
        button {
            width: 100%;
        }
        button:hover, .card a:hover {
            background: linear-gradient(90deg, #1b4332 0%, #2d6a4f 100%);
            transform: scale(1.03);
        }
        button:active, .card a:active {
            transform: scale(0.97);
        }
        .card p {
            font-size: 18px;
            color: #333;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    @yield('content')

    <!-- สคริปต์สร้างเกล็ดหิมะตกอัตโนมัติ -->
    <script>
        const snowContainer = document.body;
        const snowSymbols = ['❄', '❅', '❆', '•'];

        for (let i = 0; i < 40; i++) {
            const snow = document.createElement('div');
            snow.className = 'snowflake';
            snow.textContent = snowSymbols[Math.floor(Math.random() * snowSymbols.length)];
            snow.style.left = Math.random() * 100 + 'vw';
            snow.style.fontSize = (Math.random() * 14 + 10) + 'px';
            snow.style.opacity = Math.random() * 0.7 + 0.3;
            snow.style.animationDuration = (Math.random() * 5 + 5) + 's, ' + (Math.random() * 2 + 2) + 's';
            snow.style.animationDelay = (Math.random() * 5) + 's';
            snowContainer.appendChild(snow);
        }
    </script>
</body>
</html>
