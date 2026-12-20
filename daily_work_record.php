<?php
include 'header.php';
$advocateid = $_GET["advocate-id"];
$bbaid = $_GET["bbaid"];
$redalert = "";
$done = "";
$searchsql = "SELECT * FROM advocatelist WHERE aid='$advocateid'";
$searchresult = mysqli_query($conn, $searchsql);
$searchcount = mysqli_num_rows($searchresult);
if ($searchcount > 0) {
    $row = mysqli_fetch_assoc($searchresult);
    $aid = $row["aid"];
    $aname = $row["banglaname"];
    $mobile = $row["amobile"];
    $fatherorhusband = $row["afname"];
    $sanadno = $row["asanadno"];
    $adoentroll = $row["adoentroll"];
    $adoentroll = date("d-m-Y", strtotime($adoentroll));
}
if (isset($_POST['sumbit'])) {
    $renewFee = $_POST['renewFee'];
    $renewFine = $_POST['renewFine'];
    $bf = $_POST['bf'];
    $bfFine = $_POST['bfFine'];
    $reliefFee = $_POST['reliefFee'];
    $others = $_POST['others'];
    $total = $_POST['total'];
    $comment = $_POST['comment'];
    $paid_year = $_POST['paid_year'];
    if ($paid_year < 2022 || $paid_year > 2050) {
        $done = "<h4 class='done'>Paid Year Not correct</h4> ";
    } else {

        //echo "Name - $name <br> Father: $fname <br> $enrollDate <br> $sanadNo <br> $renewFee <br> $renewFine <br> $bf <br> $bfFine <br> $reliefFee <br> $others <br> $total";
        $sql = ("INSERT INTO bar_council_fee (datetime,uid,uip,aid,bbaid,name,mobile,father_or_husband,sanad,date_of_enroll,paid_year,renewal_fee,renewal_fine,bf,bf_fine,relief,others,total,comment,trxid) VALUES ('$today','$userid','$ip','$advocateid','$bbaid','$aname','$mobile','$fatherorhusband','$sanadno','$adoentroll','$paid_year','$renewFee','$renewFine','$bf','$bfFine','$reliefFee','$others','$total','$comment','$random_digit')");
        if (mysqli_query($conn, $sql)) {

            $done = "<h4 class='done'>New record created successfully <a href='barcouncilfee_print.php?advocateid=$aid&transaction=$random_digit'>PRINT PREVIEW</a></h4> ";
        } else {
            "Error : " . $sql . "<br" . mysqli_error($conn);
        }
    }
}


?>


<section class="sec">
    <h2 style="width:348px; margin-left:36%;">Bar Council Form</h2>

    <?php echo $redalert, $done; ?>

    <div class="row">
        <div class="PI">

            <form action="" method="POST">
                <div class="frm">
                    <label>Advovate id : </label> <input type="number" name="adid" value="<?php echo $advocateid; ?>" readonly><br>
                    <label>BBA id : </label> <input type="text" name="bbaid" value="<?php echo $bbaid; ?>" readonly><br>

                    <label for="">Name:</label>
                    <input type="text" name="name" value="<?php echo $aname; ?>" readonly>
                    <input type="hidden" name="mobile" value="<?php echo $mobile; ?>">
                    <br>



                    <label for="">Father/Husband Name:</label>
                    <input type="text" name="fname" value="<?php echo $fatherorhusband; ?>" readonly><br>
                    <label for="">Sanad No:</label>
                    <input type="text" name="sanadNo" value="<?php echo $sanadno; ?>" readonly><br>

                    <label for="">Date of Enrollment:</label>
                    <input type="text" name="enrollDate" value="<?php echo $adoentroll; ?>" readonly><br>

                    <label for="">Paid For Year:</label>
                    <input type="number" name="paid_year" value="" min="2022" max="2050" required><br>


                    <label for="">Renewal Fee:</label>
                    <input type="number" name="renewFee" onkeyup="totalFee()" id="renewFee"><br>



                    <label for="">Renewal Fine:</label>
                    <input type="number" name="renewFine" onkeyup="totalFee()" id="renewFine"><br>



                    <label for="">BF</label>
                    <input type="number" name="bf" onkeyup="totalFee()" id="bf"><br>



                    <label for="">BF Fine</label>
                    <input type="number" name="bfFine" onkeyup="totalFee()" id="bfFine"><br>



                    <label for="">Relief Fee</label>
                    <input type="number" name="reliefFee" onkeyup="totalFee()" id="reliefFee"><br>



                    <label for="">Others</label>
                    <input type="number" name="others" onkeyup="totalFee()" id="others"><br>



                    <label for="">Total</label>
                    <input type="number" name="total" id="total"><br>
                    <label> Comment: </label> <textarea name="comment"></textarea><br>
                </div>
                <input type="submit" name="sumbit" value="Submit">
            </form>


        </div>
    </div>
    <script>
        function totalFee() {
            let renewFee = document.getElementById("renewFee").value;
            let renewFine = document.getElementById("renewFine").value;
            let bf = document.getElementById("bf").value;
            let bfFine = document.getElementById("bfFine").value;
            let reliefFee = document.getElementById("reliefFee").value;
            let others = document.getElementById("others").value;

            const total = +renewFee + +renewFine + +bf + +bfFine + +reliefFee + +others;

            document.getElementById('total').value = total;
        }
    </script>

    <?php
    include 'footer.php';

    ?>