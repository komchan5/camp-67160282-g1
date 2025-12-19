@extends('template.default')
@section('title', 'my view')
@section('content')
<h1>My view</h1>
<?php
    echo "My View Content";
    echo "<br>";
    echo "Line 2";
?>
<br>
<?php
$myval = "hello PHP";
?>
<br>
<?php
$myval = 1;
echo $myval;
$myarray = Array(1,2,3,4);
$myarray2 = [1,2,3,4];
$myarray3[] = 1;
$myarray3[] = 2;
$myarray3[] = 3;
$myarray3[] = 4;

echo $myarry[0];

print_r($myarry2);
?>
@endsection
