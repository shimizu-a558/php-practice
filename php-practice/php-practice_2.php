<?php
// Q1 tic-tac問題
echo "1から100までのカウントを開始します\n\n";

for ($time = 1; $time <= 100; $time++) {

    if ($time % 4 == 0 && $time % 5 == 0) {
        echo "tic-tac\n";
    } elseif ($time % 4 == 0) {
        echo "tic\n";
    } elseif ($time % 5 == 0) {
        echo "tac\n";
    } else {
        echo $time . "\n";
    }

}

// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];
//問題1
echo "問題1\n";
echo $personalInfos[1]['name'] . "の電話番号は" . $personalInfos[1]['tel'] . "です。";


//問題2
echo "\n\n問題2\n";
foreach ($personalInfos as $add => $personalInfo) {

    echo ($add + 1) . "番目の" . $personalInfo['name'] . "のメールアドレスは" . $personalInfo['mail'] . "で、電話番号は" . $personalInfo['tel'] . "です。\n";
}

//問題3
echo "\n\n問題3\n";
$ageList = [25, 30, 18];
foreach ($personalInfos as $add => $personalInfo) {

    $personalInfos[$add]['age'] = $ageList[$add];

}

var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}

$yamada = new Student(120, '山田');
echo "学籍番号" . $yamada->studentId . "番の生徒は" . $yamada->studentName . "です。";
// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($lesson)
    {
        echo $this->studentName . "は" . $lesson . "の授業に参加しました。学籍番号：" . $this->studentId;
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');

// Q5 定義済みクラス
echo "問題1\n";
$date = new DateTime();

$date->modify('-1 month');

echo $date->format("Y-m-d\n");


//問題2：1992年4月25日から今日までの日数
echo "問題2\n";
$date1 = new DateTime('1992-04-25');
$date2 = new DateTime();

$interval = $date1->diff($date2);

echo "あの日から" . $interval->days . "日経過しました。";
?>