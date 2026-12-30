<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Cairo:wght@200&family=Poppins:wght@100;200;300&family=Tajawal:wght@300&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | المنتجات </title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');

        body{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            align-content: start;
            gap: 20px;
            direction: rtl;
            margin: 0;
            padding: 0 24px 40px;
            background: #eef2f6;
            font-family: 'Tajawal', sans-serif;
        }
        body center,
        main{
            display: contents;
        }
        h3{
            grid-column: 1 / -1;
            margin: 0 -24px 8px;
            padding: 38px 16px;
            text-align: center;
            font: 800 32px 'Tajawal', sans-serif;
            color: #fff;
            background: #10243e;
            border-bottom: 6px solid #f4a72c;
        }
        body .card{
            width: auto !important;
            overflow: hidden;
            border: 1px solid #d7dee8;
            border-radius: 16px;
            transition: box-shadow .2s, transform .2s;
        }
        .card:hover{
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(16, 36, 62, .18);
        }
        .card img{
            width: 100%;
            height: 230px;
            object-fit: contain;
            background: #fff;
            padding: 10px;
        }
        .card-body{
            display: flex;
            flex-wrap: wrap;
            align-content: flex-start;
            gap: 8px;
            text-align: right;
            border-top: 1px solid #eef2f6;
        }
        .card-title{
            width: 100%;
            margin: 0;
            font-weight: 700;
            color: #10243e;
        }
        .card-text{
            width: 100%;
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0f766e;
        }
        .card-text::after{
            content: " $";
        }
        .card .btn{
            flex: 1;
            font-size: 14px;
            font-weight: 700;
            border-radius: 9px;
        }
        .card .btn-primary{
            background: #0f766e;
            border-color: #0f766e;
        }
        .card .btn-danger{
            color: #b42318;
            background: #fff;
            border-color: #f1b5af;
        }
        .card .btn-danger:hover{
            color: #fff;
            background: #b42318;
        }
    </style>
</head>
<body>
    <center>
        <h3>جميع المنتجات المتوفرة</h3>
    </center>
    <?php
    include('config.php');
    $result = mysqli_query($con, "SELECT * FROM prod");
    while($row = mysqli_fetch_array($result)){
        // potstrap
        echo "
        <center>
        <main>
            <div class='card' style='width: 15rem;'>
                <img src='$row[image]' class='card-img-top'>
                <div class='card-body'>
                    <h5 class='card-title'>$row[name]</h5>
                    <p class='card-text'>$row[price]</p>
                    
                    <a href='delete.php?id=$row[id]' class='btn btn-danger'>حذف منتج</a>



                    <a href='update.php?id=$row[id]' class='btn btn-primary'>تعديل منتج</a>
                </div>
            </div>
        </main>
        <center>
        ";
    }
    ?>
</body>
</html>