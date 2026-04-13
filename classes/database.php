<?php
 
class database{
   
function opencon(): PDO{
return new PDO("mysql:host=localhost;
dbname=earl",
username: "root",
password: "");
}
 //1 insert user
function InsertUser($email, $user_password_hash, $is_active, $member_since){
 $con = $this->opencon();
 try{
    $con->beginTransaction();
    $stmt = $con->prepare("INSERT INTO Users(username, user_password_hash, is_active) VALUES(?,?,?)");
    $stmt->execute([$email,$user_password_hash,$is_active]);
    $user_id =$con->lastInsertId();
    $con->commit();
return $user_id;
 }catch(PDOException $e){
    if($con->inTransaction()){
    $con->rollBack();
    }
    throw $e;
}
}
//2.
// function  password_hash($temp_password, PASSWORD_DEFAULT)
// $con = $this->opencon();
//  try{
//     $con->beginTransaction();
//     $stmt = $con->prepare("INSERT INTO password_hash(username, user_password_hash, is_active) VALUES(?,?,?)");
//     $stmt->execute([$email,$user_password_hash,$is_active]);
//     $user_id =$con->lastInsertId();
//     $con->commit();
// return $user_id;
//  }catch(PDOException $e){
//     if($con->inTransaction()){
//     $con->rollBack();
//     }
//     throw $e;
// }

function insertBorrowerUser($user_id,$borrower_id){
$con = $this->opencon();
 try{
    $con->beginTransaction();
    $stmt = $con->prepare("INSERT INTO BorrowerUser(user_id, bu_id, borrower_id) VALUES(?,?,?)");
    $stmt->execute([$firstname,$lastname,$is_active]);
    $user_id =$con->lastInsertId();
    $con->commit();
return $user_id;
 }catch(PDOException $e){
    if($con->inTransaction()){
    $con->rollBack();
    }
    throw $e;
}
}


//4.
function insertBorrower($firstname,$lastname,$email,$phone,$member_since,$is_active){
$con = $this->opencon();
 try{
    $con->beginTransaction();
    $stmt = $con->prepare("INSERT INTO Borrowers(borrower_firstname, borrorwer_lastname, is_active) VALUES(?,?,?)");
    $stmt->execute([$firstname,$lastname,$email,$phone,$member_since,$is_active]);
    $user_id =$con->lastInsertId();
    $con->commit();
return $user_id;
 }catch(PDOException $e){
    if($con->inTransaction()){
    $con->rollBack();
    }
    throw $e;
}
}
}

