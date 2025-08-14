<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="DisplayPackages.css">
</head>
<body>
    <header class="top-bar">
        <div>
            <input type="text" name="startingFrom" id="startingFrom" placeholder="Starting From" onfocus="showStartingFrom()" onblur="hideStartingFrom()">
        </div>
        <div>
            <input type="text" name="goingTo" id="goingTo" placeholder="Going To">
        </div>
        <div>
            <input type="date" name="startingDate" id="startingDate" placeholder="Starting Date">
        </div>
        <input type="number" name="guests" id="guests" placeholder="No. of Guests" min="1" max="4"> 
        <button name="searchBtn" id="searchBtn">Search</button>
        <div style="position: absolute; height: 100%; display: flex; align-items: center; background-color: transparent; right: 21px; top: 0;">
            <ion-icon name="apps-outline" style="background: inherit; font-size: 35px; color: darkbrown;"></ion-icon>
        </div>
    </header>
    <section name="imagebanner">
        <img src="" alt="" name="banner-image">
    </section>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>