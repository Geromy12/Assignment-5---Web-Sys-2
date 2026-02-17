@php
    $avg = ($prelim + $midterm + $final) / 3;
    $Letter = "";
    $remarks = "";
    $award = "";

    if($avg < 60){
        $letter = "F";
        $remarks = "Failed";
    }else if($avg >= 60 && $avg <= 69){
        $letter = "D";
        $remarks = "Failed";
    }else if($avg >= 70 && $avg <= 79){
        $letter = "C";
        if($avg >= 75){
            $remarks = "Passed";
        }
    }else if($avg >= 80 && $avg <= 89){
        $letter = "B";
        $remarks = "Passed";
    }else if($avg >= 90 && $avg <= 100){
        $letter = "A";
        $remarks = "Passed";
    }else{
        $letter = "Invalid Input";
    }

    if($avg < 90){
        $award = "No Award";
    }else if($avg >=90 && $avg <= 94){
        $award = "With Honers";
    }else if($avg >= 95 && $avg <= 97){
        $award = "With High Honor";
    }else if($avg >= 98 && $avg <= 100){
        $award = "With Highest Honor";
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="container">
        <h3>Name: <span>{{$name}}</span></h3>
        <h3>Average: <span>{{ number_format($avg,2) }}</span></h3>
        <h3>Letter Grade: <span>{{$letter}}</span></h3>
        <h3>Remarks: <span>{{$remarks}}</span></h3>
        <h3>Award: <span>{{$award}}</span></h3>
    </div>
</body>
</html>