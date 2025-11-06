<?php 
$arr = require('../app/App.php');
if (count($arr) < 1) {
    return;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Table</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fafafa;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background-color: #fff;
            cursor: pointer;
        }

        thead {
            background-color: #3f51b5;
            color: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px 15px;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:nth-child(odd) {
            background-color: #fff;
        }

        tbody tr:hover {
            background-color: #ffe0b2;
            transition: background-color 0.3s ease;
        }

        td {
            color: black;
        }

        caption {
            caption-side: top;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        .summary-container{
            width: 100%;
            display:flex;
            justify-content:center;
            margin:1rem;
        }

        .summary-box {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 25px 40px;
            width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            font-size: 1.1em;
            margin: 10px 0;
        }

        .income {
            color: #2e7d32; /* green */
            font-weight: bold;
        }

        .expense {
            color: #c62828; /* red */
            font-weight: bold;
        }

        .net {
            color: #1565c0; /* blue */
            font-weight: bold;
            border-top: 1px solid #ccc;
            padding-top: 8px;
            margin-top: 12px;
        }

        .label {
            color: #555;
        }
    </style>
</head>

<body>
    <table>
        <caption>Data Table</caption>
        <thead>
            <tr>
                <?php 
                foreach ($arr[0] as $row) {
                    echo "<th>{$row}</th>";
                }
                array_shift($arr);
                ?>
            </tr>
        </thead>

        <tbody>
            <?php 
            $collect = "";  
            $income=0;
            $expense=0;
            
            foreach ($arr as $row) {
                if (is_array($row)) {
                    $collect .= "<tr>";
                    for($j=0;$j<count($row);$j++){
                        if($j === (count($row)-1)){
                            $amount = str_replace('$','',$row[$j]);
                            if((int)$amount>0){
                                $income+=(int)$amount;
                                $collect .= "<td style='color:green;'>{$row[$j]}</td>";
                            }
                            else{
                                $expense+=(int)$amount;
                                $collect .= "<td style='color:red;'>{$row[$j]}</td>";
                            }
                        }
                        elseif($j===0){
                            $newDate = date("F j, Y",strtotime($row[$j]));
                            $collect .= "<td>{$newDate}</td>";
                        }
                        else{
                            $collect .= "<td>{$row[$j]}</td>";
                        }
                    }
                    $collect .= "</tr>";
                }
            }
            echo $collect;
            ?>  
        </tbody>
    </table>
    <div class="summary-container">
    <div class="summary-box">
        <div class="summary-item">
            <span class="label">Total Income:</span>
            <span class="income"><?php print("$" . number_format($income, 2)); ?></span>
        </div>

        <div class="summary-item">
            <span class="label">Total Expense:</span>
            <span class="expense"><?php print("$" . number_format($expense, 2)); ?></span>
        </div>

        <div class="summary-item net">
            <span class="label">Net Total:</span>
            <span><?php print("$" . number_format($income + $expense, 2)); ?></span>
        </div>
    </div>
        </div>
    
</body>
</html>
