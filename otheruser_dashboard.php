<?php
session_start();
$userloginid = $_SESSION["userid"] = $_GET['userlogid'];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <style>
        body {
            background-image: url('images/background_3.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Georgia', serif;
        }

        .imglogo {
            width: 100%;
            height: auto;
        }

        label {
            color: #5a3825;
            font-weight: bold;
            text-transform: uppercase;
            text-shadow: 1px 1px 3px rgba(90, 56, 37, 0.4);
        }

        .greenbtn {
            background-color: #8b5a2b;
            color: #f5f1e3;
            width: 95%;
            height: 45px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #d4af37;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .greenbtn:hover {
            background-color: #d4af37;
            color: #4a2f16;
            transform: scale(1.05);
        }

        .innerdiv {
            text-align: center;
            margin: 20px auto;
        }

        .leftinnerdiv {
            float: left;
            width: 25%;
            padding: 10px;
        }

        .rightinnerdiv {
            float: right;
            width: 70%;
            padding: 10px;
        }

        .innerright {
            background-color: #f3bd7e;
            padding: 20px;
            border-radius: 10px;
            color: #2B1B12;
            font-weight: bold;
            font-size: 1.1em;
            display: none;
        }

        th,
        td {
            border: 1px solid #8b5a2b;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #8b5a2b;
            color: #f5f1e3;
        }

        td {
            background-color: #d4af37;
            color: #4a2f16;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
    </style>
</head>

<body onload="openpart('myaccount')"> <!-- Show My Account by default -->

    <?php include("data_class.php"); ?>

    <div class="container">
        <div class="innerdiv">
            <div class="row">
                <img class="imglogo" src="images/heading_4.jpg" />
            </div>

            <div class="leftinnerdiv">
                <button class="greenbtn" onclick="openpart('myaccount')">
                    <img class="icons" src="images/icon/profile.png" width="30px" height="30px" /> My Account
                </button>
                <button class="greenbtn" onclick="openpart('requestbook')">
                    <img class="icons" src="images/icon/book.png" width="30px" height="30px" /> Request Book
                </button>
                <button class="greenbtn" onclick="openpart('issuereport')">
                    <img class="icons" src="images/icon/monitoring.png" width="30px" height="30px" /> Book Report
                </button>
                <a href="index.php">
                    <button class="greenbtn">
                        <img class="icons" src="images/icon/logout.png" width="30px" height="30px" /> LOGOUT
                    </button>
                </a>
            </div>

            <div class="rightinnerdiv">
                <div id="myaccount" class="innerright">
                    <button class="greenbtn">My Account</button>
                    <?php
                    $u = new data;
                    $u->setconnection();
                    $recordset = $u->userdetail($userloginid);

                    foreach ($recordset as $row) {
                        $name = $row[1];
                        $email = $row[2];
                        $type = $row[4];
                    }
                    ?>
                    <p><u>Person Name:</u> <?php echo $name ?></p>
                    <p><u>Person Email:</u> <?php echo $email ?></p>
                    <p><u>Account Type:</u> <?php echo $type ?></p>
                </div>

                <div id="issuereport" class="innerright">
                    <button class="greenbtn">BOOK RECORD</button>
                    <?php
                    $recordset = $u->getissuebook($userloginid);
                    echo "<table>
                        <tr><th>Number</th><th>Book Name</th><th>Issue Date</th><th>Return Date</th><th>Fine</th><th>Return</th></tr>";
                    foreach ($recordset as $row) {
                        echo "<tr>
                            <td>{$row[0]}</td>
                            <td>{$row[3]}</td>
                            <td>{$row[6]}</td>
                            <td>{$row[7]}</td>
                            <td>{$row[8]}</td>
                            <td><a href='otheruser_dashboard.php?returnid={$row[0]}&userlogid={$userloginid}'><button class='btn btn-primary'>Return</button></a></td>
                          </tr>";
                    }
                    echo "</table>";
                    ?>
                </div>

                <div id="requestbook" class="innerright">
                    <button class="greenbtn">Request Book</button>
                    <?php
                    $recordset = $u->getbookissue();
                    echo "<table>
                        <tr><th>Image</th><th>Book Name</th><th>Author</th><th>Branch</th><th>Price</th><th>Request</th></tr>";
                    foreach ($recordset as $row) {
                        echo "<tr>
                            <td><img src='uploads/{$row[1]}' width='100px' height='100px' style='border:1px solid #333;'></td>
                            <td>{$row[2]}</td>
                            <td>{$row[4]}</td>
                            <td>{$row[6]}</td>
                            <td>{$row[7]}</td>
                            <td><a href='requestbook.php?bookid={$row[0]}&userid={$userloginid}'><button class='btn btn-primary'>Request Book</button></a></td>
                          </tr>";
                    }
                    echo "</table>";
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openpart(portion) {
            var sections = document.getElementsByClassName("innerright");
            for (var i = 0; i < sections.length; i++) {
                sections[i].style.display = "none";
            }
            document.getElementById(portion).style.display = "block";
        }
    </script>

</body>

</html>