<?php
require('fpdf/fpdf.php');
//Checking weather it is a valid request or not
if(isset($_POST['submit'])){
    //Taking the files from input
    $file = $_FILES['file'];
    //Getting the file name of the uploaded file
    $fileName = $_FILES['file']['name'];
    //Getting the Temporary file name of the uploaded file
    $fileTempName = $_FILES['file']['tmp_name'];
    //Getting the file size of the uploaded file
    $fileSize = $_FILES['file']['size'];
    //getting the no. of error in uploading the file
    $fileError = $_FILES['file']['error'];
    //Getting the file type of the uploaded file
    $fileType = $_FILES['file']['type'];

    //Getting the file ext
    $fileExt = explode('.',$fileName);
    $fileActualExt = strtolower(end($fileExt));

    //Array of Allowed file type
    $allowedExt = array("txt");

    //Checking, Is file extentation is in allowed extentation array
    if(in_array($fileActualExt, $allowedExt)){
        //Checking, Is there any file error
        if($fileError == 0){
            //Checking,The file size is bellow than the allowed file size
            if($fileSize < 10000000){
                //File destination
                $uploads_dir = "C:\Users\Dell\Desktop";
                //function to move temp location to permanent location
                move_uploaded_file($fileTempName, "$uploads_dir/$fileName");
                //Message after success
                class PDF extends FPDF {
                    // Function to set the document footer
                    function footer() {
                        $this->SetY(-20);
                        $this->SetFont('Arial', 'I', 10);
                        $this->SetTextColor(128);
                        $this->Cell(0, 10, ''
                            .$this->PageNo(), 0, 0, 'C');
                    }
                    // Function to set the content from a external file
                    function pdfconverter($file) {
                        // Read text file
                        $fileName = $_FILES['file']['name'];
                        $text = "C:\Users\Dell\Desktop/$fileName";
                        $f = fopen($text, 'r');
                        $txt = fread($f, filesize($text));
                        fclose($f);

                        $this->SetFont('Times', '', 12);
                        $this->MultiCell(0, 5, $txt); // It prints texts with line breaks
                        $this->Ln(); //Puts a Line break
                        $this->SetFont('', 'I'); // Set font in italics
                        $this->Cell(0, 5, '(end of content)');
                    }
                    function showpdf($file) {
                        $fileName = $_FILES['file']['name'];
                        $text = "C:\Users\Dell\Desktop/$fileName";
                        $this->AddPage();
                        $this->pdfconverter($text);
                    }
                }
                    // Initiate a PDF object
                    $fileName = $_FILES['file']['name'];
                    $text ="C:\Users\Dell\Desktop/$fileName";
                    $pdf = new PDF();
                    $pdf->showpdf(
                        $text
                    );
                    $pdf->Output();
                    unlink("C:\Users\Dell\Desktop/$fileName");
            }else{
                //Message,If file size greater than allowed size
                echo "File Size Limit beyond acceptance";
            }
        }else{
            //Message, If there is some error
            echo "Something Went Wrong Please try again!";
        }
    }else{
        //Message,If this is not a valid file type
        echo "You can't upload this extention of file. Please select a file with extension .txt";
    }
}
?>