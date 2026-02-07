<?php
/*
========================================
PHP Practice – Junior Developer (Set)
========================================
*/

/*
Q1. Remove Duplicates (Without array_unique)

Given:
$arr = [1,2,2,3,4,4,5];

Return:
[1,2,3,4,5]
*/
function removeDuplicates($arr){
   $result = [];
   for($i = 0; $i < count($arr); $i++){
      if(!in_array($arr[$i], $result)){
         $result[] = $arr[$i];
      }
   }

   return $result;
}

/*
Q2. Reverse Words Order

Input:
"PHP is very powerful"

Output:
"powerful very is PHP"

(Do not use array_reverse())
*/
function sentenceReverse($sentence){
   $wordsArr = explode(" ", $sentence);
   $tempArr = [];
   for($i = count($wordsArr); $i > 0; $i--){
      $tempArr[] = $wordsArr[$i - 1];
   }


   return implode(" ", $tempArr);
}



/*
Q3. Find Missing Number

Given numbers from 1–10 but one number is missing.

Example:
[1,2,3,4,5,6,8,9,10]

Return:
7
*/
function checkMissing($arr){
   $startingNumber = $arr[0];
   $endingNumber = $arr[count($arr) - 1];
   $result = null;

   for($i = $startingNumber; $i <= $endingNumber; $i++){
      if(!in_array($i, $arr)){
         $result = $i;
      }
   }

   return $result;
}

/*
Q4. Count Vowels in String

Input:
"Hello World"

Output:
3
(vowels: e, o, o)
*/

function countVowels($str){
   $vowelsArr = ["a","e","i","o","u"];
   $wordsArr = str_split($str);
   $countResult = 0;

   for($i = 0; $i < count($wordsArr); $i++){
      if(in_array(strtolower($wordsArr[$i]), $vowelsArr)){
         $countResult += 1;
      }
   }

   return $countResult;
}


/*
Q5. Highest Price Product

$products = [
  ['name'=>'Mouse','price'=>10],
  ['name'=>'Keyboard','price'=>20],
  ['name'=>'Monitor','price'=>100]
];

Return the product name with highest price.
*/

function PriceChecker($arr){
   $result = [
      "name" => "", "price" => 0
   ];

  for($i = 0; $i < count($arr); $i++){
    if($arr[$i]['price'] > $result['price']){
      $result['name'] = $arr[$i]['name'];
      $result['price'] = $arr[$i]['price'];
    }
  }
   

   return $result['name'];
}


?>
