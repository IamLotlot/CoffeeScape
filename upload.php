<?php
    if (isset($_POST['proceedBtn']) && isset($_FILES['import-id'])) {
      include "db_conn.php";
      
      echo "<pre>";
      print_r($_FILES['import-id']);
      echo "</pre>";

      $img_name = $_FILES['import-id']['name'];
      $img_size = $_FILES['import-id']['size'];
      $tmp_name = $_FILES['import-id']['tmp_name'];
      $error = $_FILES['import-id']['error'];

      if ($error === 0) {
        if ($img_size > 2250000) {
          $em = "Your file is too large";
          header("Location: Menu.php?error=$em");
        } else {
          $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
          $img_ex_lc = strtolower($img_ex);

          $allowed_exs = array("jpg", "jpeg", "png");

          if (in_array($img_ex_lc, $allowed_exs)) {
            $new_img_name = uniqid("IMG-", true).'.'.$img_ex_lc;
            $img_upload_path = 'css/images/uploads/'.$new_img_name;
            move_uploaded_file($tmp_name, $img_upload_path);

            //Database
            $username = "test";
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $contact = $_POST['contact'];
            $address = $_POST['address'];
            $gtotal = $_POST['gtotal'];
            $status = "processing";//processing - accepted - denied

            $sql = "INSERT INTO orders (username, fullname, email, contact, address, total, status, image) 
                    VALUES ('$username', '$fullname', '$email', $contact, '$address', '$gtotal', '$status', '$new_img_name')";
            mysqli_query($conn, $sql);
            header("Location: Order.php");
            //echo "$gtotal";
            //header($gtotal);
          } else {
            $em = "File type is invalid";
            header("Location: Menu.php?error=$em");
          }
        }
      } else {
        $em = "Unknown error occured";
        header("Location: Menu.php?error=$em");
      }
    } else {
      header("Location: Menu.php");
    }
?>