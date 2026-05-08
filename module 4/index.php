<?php

// phpinfo();

    // $x = "hello";
    // print_r($x);

    // $x = 5;
    // echo gettype($x). "<br>";
    // $y = 15.4;
    // echo gettype($y). "<br>";
    // $z = "hello";
    // echo gettype($z). "<br>";

    // function displayPHPVersion()
    // {
    //     echo "this is php". phpversion();
    // }
    // displayPHPVersion();

    // function string()
    // {
    //     echo "hello world ";
    // }
    // string();

    // function sum(){
    //     $value = 120+20;
    //     echo $value;
    // }
    // sum();

    // function maximum($x,$y){
    //     if($x>$y){
    //         return $x;
    //     }else{
    //         return $y;
    //     }
    // }
    // $test = maximum(20,40);
    // echo $test;


    // function pjestimi($n){
    //     if(($n%2)==0){
    //         return "$n eshte e pjestueshme me dy";
    //     }else{
    //         return "$n nuk eshte e pjestueshme me dy";
    //     }
    // }
    // print_r(pjestimi(10));

    // $x = 5;
    // function localvariable(){
    //     $y =10;
    //     echo $y;
    // }
    // localVariable();
    // echo $x;


    // $x = 5;
    // $y = 10;
    // function sum(){
    //     global $x,$y;
    //     $c = $x+$y;
    // }
    // sum();
    // echo $c;

    
    // function callCounter(){
    //     static $count = 0;
    //     $count++;
    //     echo"The value of count variable is:$count";
    // }
    // callCounter();
    // callCounter();
    // callCounter();

    // $sport = array('football',;'basketball','handball','voleyball');
    // echo $sport[3];
    // $sport = array('football',;'basketball','handball','voleyball');
    // echo end($sport);
    // echo count($sport);

    // for($i=0;$i<4;$i++){
    //     echo $sport[$i],'/n';
    // }
    // echo "<br>";
    // $len = count($sport);
    // for($i=0;$i<$len;$i++){
    //     echo $sport[$i],"/n";
    // }

    // $sport = array('football','basketball','handball','voleyball');
    // array_push($sport,'rubgy');
    // var_dump($sport);

    // echo "<br>";

    // array_pop($sport);
    // var_dump($sport);

    // echo "<br>";

    // array_shift($sport);
    // var_dump($sport);

    // echo "<br>";

    // array_unshift($sport,"Tennis");
    // var_dump($sport);

    $redbull = array('0% Sugar','Orginal','Summer Edition','Cherry Sakura');
    $output1 = array_slice($redbull,2);
    $output1 = array_slice($redbull,-2,1);
    $output3 = array_slice($redbull,0,3);
    var_dump($output1,$output2,$output3);
     

?>