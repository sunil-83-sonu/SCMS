<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Database connection
$conn = mysqli_connect("localhost","root","","scms_db");

if(isset($_FILES['excel']['name'])){

    $file = $_FILES['excel']['tmp_name'];

    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();

    foreach($sheet->getRowIterator() as $row){

        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        $data = [];

        foreach($cellIterator as $cell){
            $data[] = $cell->getValue();
        }

        // Excel Format:
        // Column A = Name
        // Column B = Email
        // Column C = Password

        $name = $data[0];
        $email = $data[1];
        $password = $data[2];

        if($email != "email"){ // header skip karega

            mysqli_query($conn,
            "INSERT INTO students(name,email,password)
            VALUES('$name','$email','$password')");
        }
    }

    echo "✅ Students Imported Successfully!";
}

?>
