<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>
<style>
    .teks{
        font-size:2em;
        font-weight:bold;
        background:linear-gradient(990deg, #ff8a00, #e52e71, #00c6ff);
        background-size:200%;
        background-clip:text;
        color:transparent;
        animation: text-animation 7s infite lienar;
    }
    @keyframes text-animation{
        0%{
            background-position:0%;
        }
        100%{
            background-position:200%;
        }
    }
</style>
<body>
    <header>
        <div class="header-container">
            <div class="teks">PT. IT NASIONAL</div>
            <div class="search-container">
                <input type="text" placeholder="Cari anime di v1.animasi.top">
                <button>Cari</button>
            </div>
        </div>
    </header>
    <nav>
        <ul>
            <li><a href="#">DATA USER</a></li>
            
        </ul>
    </nav>
</body>
</html>