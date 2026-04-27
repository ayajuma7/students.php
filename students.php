
<?php
$students= [
["name"=>"محمد" ,"grade" => 96 , "age"=> 23] ,
["name"=>"أحمد" ,"grade" => 85 , "age"=> 22] ,
["name"=>"أميرة" ,"grade" => 70 , "age"=> 23] ,
["name"=>"آيات" ,"grade" => 68 , "age"=> 24] ,
["name"=>"كرم" ,"grade" =>74, "age"=> 21] ,
["name"=>"علي" ,"grade" => 58, "age"=> 26] ,
["name"=>"آية" ,"grade" => 95 , "age"=> 20] 
];

function calculateStatus($grade){
    if ($grade >=90){
        return "ممتاز ";
    }elseif ($grade >= 80){
return "جيد جداً";
    }elseif ($grade >= 70){
return "جيد";
}elseif ($grade >= 60){
return "مقبول";
}else{
return "راسب";
}
}
$grade =array_column ($students , "grade");
$maxGrade =max($grade);
$minGrade = min ($grade);
$averageGrade =array_sum($grade)/count($grade);
$passingcount =0;
foreach ($students as $student) {
    if ($student ["grade"]>=60 ){
        $passingcount++;

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جدول بيانات الطلبة </title>
</head>
<body>
<div class ="container">
    <div class = "title-wrapper">
    <h1> الدرجات الطلبة </h1>
</div>


<style>
    table ,th,td {
        border :1px solid black;
        border-collapse :collapse ;

    }
    th ,td{
padding :12px ,20px ;
txet-align :center ;

    }
    
    </style>
<table>

    <thead>
        <tr>
        
            <th>   اسم الطالب  </th>
            <th>   الدرجة (0-100)  </th>
            <th>   العمر  </th>
            <th>   الحالة الدراسية  </th>
</tr>
</thead>
<tbody>
<?php
$counter =1;
foreach ($students as $student){
    $status =calculateStatus ($student["grade"]);
    $statusClass="";
    switch ($status){
        case 'ممتاز':
            $statusClass =" status-excellent";
            break;
            case 'جيد جداً':
                            $statusClass =" status-very-good";

                break;
                case 'جيد':
            $statusClass =" status-good";
                    break;
                    case 'مقبول':
            $statusClass =" status-pass";
                        break;
                        default :
                        $statusClass= "ststus-fail";

    }
    echo "<tr>" ;
    //echo "<td>{$counter}</td>";
    echo "<td> {$student ["name"] }</td>";
        echo "<td> {$student ["grade"] }</td>";
            echo "<td> {$student ["age"] }</td>";
            echo "<td class ='{statusClass}'> {$status} </td>";
            echo "</tr>";
            $counter++;
}
?>
</tobody>
 </table>

     <div class ="stats">
    <div class ="stat_card">
<h3> أعلى درجة </h3>
<p><?php echo $maxGrade ;?></p>
                    </div>
             <div class ="stat_card">
           <h3> أقل درجة </h3>
<p><?php echo $minGrade ;?></p>
                    </div>
      <div class ="stat_card">
           <h3> معدل الدرجات </h3>
<p><?php echo round($averageGrade,2) ;?></p>
                    </div>
                      <div class ="stat_card">
           <h3>عددالطلاب الناجحين  </h3>
   <p><?php echo $passingcount ?></p>
                    </div>
                    <div class = "footer">
                        
                        "Good luck ^_^ "
                    </div>
</body>
</html>