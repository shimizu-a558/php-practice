<?php
// Q1 変数と文字列
$lastname ='「清水」';

$introduction = '私の名前は'.$lastname.'です。';
echo $introduction;

// Q2 四則演算
$num = 5 * 4;
var_dump($num);

$num /= 2;
var_dump($num);

// Q3 日付操作
date_default_timezone_set('Asia/Tokyo');

$time=date('Y年m月d日　H時i分s秒');
echo '現在の時刻は、'.$time.'です。';

// Q4 条件分岐-1 if文
$device = 'windows';

if($device === 'windows')
{
    echo '使用OSは、Windowsです。';
}

else{
    if($device === 'mac'){
        echo '使用OSは、Macです。';
     }
    
    else{
        echo 'どちらでもありません。';
    }
}


// Q5 条件分岐-2 三項演算子
$age = 18;
$howage = ($age <= 18) ? '未成年です。':'成人です';
echo $howage;

// Q6 配列
$live = ['神奈川県','東京都','千葉県','栃木県','茨城'];
echo($live[3].'と'.$live[4].'は関東地方の都道府県です。');

// Q7 連想配列-1
$add = [
    '東京都'=>'新宿区',
    '神奈川県'=>'横浜市',
    '千葉県'=>'千葉市',
    '埼玉県'=>'さいたま市',
    '茨城県'=>'宇都宮市',
    '群馬県'=>'前橋市',
    '栃木県'=>'水戸市'
    ];
foreach ($add as $prefecture => $city){
    echo "\n".$city;
}

// Q8 連想配列-2
$add = [
    '東京都'=>'新宿区',
    '神奈川県'=>'横浜市',
    '千葉県'=>'千葉市',
    '埼玉県'=>'さいたま市',
    '栃木県'=>'宇都宮市',
    '群馬県'=>'前橋市',
    '茨城県'=>'水戸市'
    ];
    
$input = '埼玉県';
if ($add[$input]){
    echo $input.'の県庁所在地は'.$add[$input].'です。';
}else{
    echo '埼玉ではありません';
}

// Q9 連想配列-3
$add = 
[
 '関東地方' => [
 '東京都' => '新宿区',
 '神奈川県' => '横浜市',
 '千葉県' => '千葉市',
 '埼玉県' => 'さいたま市',
 '栃木県' => '宇都宮市',
 '群馬県' => '前橋市',
 '茨城県' => '水戸市'
],
 '関西地方' => [
 '大阪府' => '大阪市',
 '京都府' => '京都市'
 ]
];

foreach ($add as $region => $coice) {
foreach ($coice as $pref => $city) {
if ($region == '関東地方') {
echo $pref . 'の県庁所在地は、' . $city . "です。\n";
 } else {
echo $pref . "は関東地方ではありません。\n";
}
}
}

// Q10 関数-1
function hello($name)
{
    echo $name."さん、こんにちは。\n";
}
hello('金谷');
hello('安藤');

// Q11 関数-2
function calcTaxInPrice($price)
{
    return $price * 1.1;
}
$praice = 1000;
$calcTaxInPrice = calcTaxInPrice($praice);

echo $praice."の商品の税込み価格は".$calcTaxInPrice."円です。\n";

// Q12 関数とif文
function distinguishNum($num)
{
    if ($num % 2 == 0) {
     return "偶数です。";
    }
        else{ 
        return '奇数です。';
        }
}

$num = 7;
echo $num.'は'.distinguishNum($num);

// Q13 関数とswitch文
function evaluateGrade($result){
    
switch ($result) {
    case 'A':
    case 'B':
        echo'合格です。';
        break;
    case 'C':
        echo'合格ですが追加課題があります。';
        break;
    case 'D':
        echo'不合格です。';
        break;
    default:
        echo '判定不明です。講師に問い合わせてください。';
        break;
}
}

evaluateGrade('D');

?>