<?php
session_start();

require 'inc/config.class.php';

class functions_class  extends DBConnect{

    public $error;
    public $succ;
    public $num = '1';
    public $player_Face;
    public $Player_Name;
    public $player_Cps;
    public $player_Class;
    public $player_Level;
    public $player_VIPLevel;
    public $fp;
    public $stauts;
    public $open_DB_Class;
//Home Rank Function
    public function rank_func(){
        $connection=$this->Connection();
        $stmt = $connection->prepare("SELECT Name,ConquerPoints,Level,Face,Class,VIPLevel FROM entities LIMIT 4");
            $stmt->execute(array());
            if ($stmt->rowCount() > 0) { // If Exist = 1 Else = 0
            ?>
        <!--START HTML RANK -->
     <div class="player-rank-continer">
          <div class="player-rank-box">
            <?php
            while($row= $stmt->fetch(PDO::FETCH_ASSOC))
                {
                    $this->player_Face     =        $row['Face'];
                    $this->Player_Name     =        $row['Name'];
                    $this->player_Cps      =        $row['ConquerPoints'];
                    $this->player_Class    =        classs($row['Class']);
                    $this->player_Level    =        $row['Level'];
                    $this->player_VIPLevel =        $row['VIPLevel'];
                  ?>
                       <div class="player-rank-card">
                           <span><?php  echo $this->num?></span>
                              <img src="inc/image/faces/<?php echo $this->player_Face ;?>.jpg " title="avatar" alt="avatar" height="100" width="100">
                           <h4><i class="fas fa-signature"></i> <?php echo $this->Player_Name ; ?></h4>

                           <ul class="player-rank-list">
                                   <li class="player-rank-list"><i class="fa fa-diamond" aria-hidden="true"></i> CPS : <?php echo $this->player_Cps ; ?></li>
                                   <li class="player-rank-list"><i class="fa fa-user-secret" aria-hidden="true"></i>  Class :<?php echo $this->player_Class ; ?></li>
                                   <li class="player-rank-list"><i class="fa fa-level-up" aria-hidden="true"></i> Level : <?php echo $this->player_Level ; ?></li>
                                   <li class="player-rank-list"><i class="fa fa-level-up" aria-hidden="true"></i> VIPLevel : <?php echo $this->player_VIPLevel ; ?></li>

                               </ul>
                       </div>
             <?php
                    $this->num++;
           }
         ?>
        </div>
    </div>
        <!--END -->
            <?php
        }
    }

// join Function
    public function Join_Func($username,$password,$repassword,$email,$rand){

    $connection=$this->Connection();
    $username = filter_var($username, FILTER_SANITIZE_STRING);
    $password = filter_var($password, FILTER_SANITIZE_STRING);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $stmt = $connection->prepare("SELECT Username FROM accounts WHERE Username='$username'");
    $stmt->execute(array($username));

    if (!empty($username ) && !empty($password) && !empty($repassword) && !empty($email)) {
        if (preg_match('/^[a-zA-Z0-9]+$/', $username)){
            if (preg_match('/^[a-zA-Z0-9]+$/', $password)){
                if ($password == $repassword){
                     if (strlen($username) >= 5 && strlen($username) <=20){
                         if (strlen($password) >= 6 && strlen($password) <=26){
                             if ($_SESSION['magic']==$rand) {
                                 if ($stmt->rowCount() > 0) {
                                     $this->error = "<div class='join_error_msg'>
                                        <img style='width:50px;' src='../images/icon/error_icon.png'>
                                        <p>
                                        <i class='fas fa-exclamation-triangle'></i>
                                        Username Is Exist
                                        </p>
                                        <a href=''>Try Again</a>
                                      </div>";
                                 } else {
                                 $stmt = $connection->prepare('INSERT INTO accounts
                                  (
                                    Username ,
                                    Password ,
                                    Email)
                                  VALUES
                                  (
                                    :username ,
                                    :password ,
                                    :email)
                                  ');
                                 $stmtexecute = $stmt->execute(
                                     array
                                     (
                                         'username' => $username,
                                         'password' => $password,
                                         'email' => $email
                                     ));
                             }
                         } else {
                             $this->succ = "<div class='join_error_msg'>
                             <img style='width:50px;' src='../images/icon/success.png'>
                             <p>
                             <i class='fas fa-exclamation-triangle'></i>
                             Captcha Is Incorrect! .
                             </p>
                             <a href=''>Try Again</a>
                           </div>";
                         }
                         if(isset($stmtexecute)){
                             $this->succ = "<div class='join_error_msg succ'>
                             <img style='width:50px;' src='../images/icon/success.png'>
                             <p>
                             <i class='fas fa-exclamation-triangle'></i>
                             Account Created Successfully.
                             </p>
                             <a href=''>Try Again</a>
                           </div>";
                         }
                     } else {
                         $this->error = "<div class='join_error_msg'>
                           <img style='width:50px;' src='../images/icon/error_icon.png'>
                           <p>
                            <i class='fas fa-key'></i>                    
                             [ Password ] Must Be At Least 6 To 26 Characters Long Characters
                         </p>
                         <a href=''>Try Again</a>
                         </div>";
                    }
                } else {
                    $this->error = "<div class='join_error_msg'>
                   <img style='width:50px;' src='../images/icon/error_icon.png'>
                   <p>
                   <i class='fas fa-user'></i>
                    [ UserName ] Must Be At Least 5 To 20 Characters Long Characters
                 </p>
                 <a href=''>Try Again</a>
                 </div>";
                 }
              } else {
                    $this->error = "<div class='join_error_msg'>
                   <img style='width:50px;' src='../images/icon/error_icon.png'>
                   <p>
                   <i class='fas fa-key'></i>                    
                     Your Password Does`t Match Confirm Password
                 </p>
                 <a href=''>Try Again</a>
                 </div>";
                }
            } else {
                $this->error = "<div class='join_error_msg'>
               <img style='width:50px;' src='../images/icon/error_icon.png'>
               <p>
               <i class='fas fa-hat-cowboy'></i>
               Allow only English Letters And Numbers [ Password ]
             </p>
             <a href=''>Try Again</a>
             </div>";
            }
        } else {
            $this->error = "<div class='join_error_msg'>
               <img style='width:50px;' src='../images/icon/error_icon.png'>
               <p>
               <i class='fas fa-hat-cowboy'></i>
               Allow only English Letters And Numbers [ Username ]
             </p>
             <a href=''>Try Again</a>
             </div>";
        }
    } else {
    $this->error = "<div class='join_error_msg'>
         <img style='width:50px;' src='../images/icon/error_icon.png'>
         <p>
         <i class='fas fa-user-shield'></i>
         All Fields Required.
         </p>
         <a href=''>Try Again</a>
       </div>";
    }
 }
//Server information
    public function server_info_func_online() {
            $connection=$this->Connection();
                   $stmt = $connection->prepare("SELECT OnlineCount FROM Online LIMIT 1");
 $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
             if ($row && isset($row['OnlineCount'])) {
            echo '<i class="fas fa-plug"></i> Accounts Online : Online>' ;
        }
            
            $this->fp = @fsockopen($DB_HOSTNAME, $this->SERVER_PORT, $DB_USERNAME, $DB_PASSWORD);
            if ($this->fp){
                $this->stauts='<i class="fas fa-signal"></i> Server : <span style="color:lime;">Online</span>';
            } else {
                $this->stauts='<i class="fas fa-signal"></i> Server : <span style="color:red;">Offline</span>';
            }
    }
//Accounts Count
    public function server_info_func_accounts() {
        $connection=$this->Connection();
        $stmt = $connection->prepare("SELECT count(Username) FROM accounts");
        $stmt->execute(array());
        $row= $stmt->fetch(PDO::FETCH_ASSOC);
        foreach ($row as $accounts){
            echo '<i class="fas fa-user-circle"></i> Accounts : '. $accounts;
        }

    }

//New Event Function
     public function New_Events(){
         $connection=$this->Connection();
         $stmt = $connection->prepare("SELECT title,description,image_url FROM events");
         $stmt->execute(array());
            if ($stmt->rowCount() > 0) {
                while ($row= $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $this->event_title = $row['title'];
                    $this->event_description = $row['description'];
                    $this->event_image_url = $row['image_url'];
                ?>
                    <div class="event-box-continer">
                        <div class="event-box">
                            <div class="new-event">
                                <h4><?php echo $this->event_title; ?> </h4>
                                <p><?php echo $this->event_description; ?></p>
                                <div class="event-poster">
                                    <img src="<?php echo $this->event_image_url;?>">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
            }
     }

    //Rank Function
    public function ranking_func(){
        $connection=$this->Connection();
        $stmt = $connection->prepare("SELECT Name,ConquerPoints,Level,Face,Class,VIPLevel FROM entities LIMIT 12");
        $stmt->execute(array());
        if ($stmt->rowCount() > 0) { // If Exist = 1 Else = 0
            ?>
            <!--START HTML RANK -->
            <div class="player-rank-continer">
                <div class="player-rank-box">
                    <?php
                    while($row= $stmt->fetch(PDO::FETCH_ASSOC))
                    {
                        $this->player_Face     =        $row['Face'];
                        $this->Player_Name     =        $row['Name'];
                        $this->player_Cps      =        $row['ConquerPoints'];
                        $this->player_Class    =        classs($row['Class']);
                        $this->player_Level    =        $row['Level'];
                        $this->player_VIPLevel =        $row['VIPLevel'];
                        ?>
                        <div class="player-rank-card">
                            <span><?php  echo $this->num?></span>
                            <img src="inc/image/faces/<?php echo $this->player_Face ;?>.jpg " title="avatar" alt="avatar" height="100" width="100">
                            <h4><i class="fas fa-signature"></i> <?php echo $this->Player_Name ; ?></h4>

                            <ul class="player-rank-list">
                                <li class="player-rank-list"><i class="fa fa-diamond" aria-hidden="true"></i> CPS : <?php echo $this->player_Cps ; ?></li>
                                <li class="player-rank-list"><i class="fa fa-user-secret" aria-hidden="true"></i>  Class :<?php echo $this->player_Class ; ?></li>
                                <li class="player-rank-list"><i class="fa fa-level-up" aria-hidden="true"></i> Level : <?php echo $this->player_Level ; ?></li>
                                <li class="player-rank-list"><i class="fa fa-level-up" aria-hidden="true"></i> VIPLevel : <?php echo $this->player_VIPLevel ; ?></li>

                            </ul>
                        </div>
                        <?php
                        $this->num++;
                    }
                    ?>
                </div>
            </div>
            <!--END -->
            <?php
        }
    }
//Login Function
    public function login_func($ln_user_id,$ln_user_key){
        $connection=$this->Connection();
        if (!empty($ln_user_id) || !empty($ln_user_key)) {
            if (preg_match('/^[a-zA-Z0-9]+$/', $ln_user_id)) {
                if (preg_match('/^[a-zA-Z0-9]+$/', $ln_user_key)){
                    $login_stmt = $connection->prepare("SELECT Username , Password FROM accounts WHERE Username= ? AND Password= ?");
                    $login_stmt->execute(array($ln_user_id,$ln_user_key));
                    if ($login_stmt->rowCount() > 0) { // If Exist = 1 Else = 0
                        $GET_DATA = $login_stmt->fetch(PDO::FETCH_BOTH);
                        $Session_ln_id=$GET_DATA['Username'];
                        session_start();
                        $_SESSION['Username'] = $Session_ln_id;
                        header('location:user');
                    } else {
                        $this->error = "<div class='join_error_msg'>
                        <img style='width:50px;' src='../images/icon/error_icon.png'>
                        <p>
                        <i class='fas fa-exclamation-triangle'></i>
                        Your [ <span style='color:red;'> ". $ln_user_id . " </span> ] or [ <span style='color:red;'> ". $ln_user_key ." </span> ] is Worng!
                      </p>
                      <a href=''>Try Again</a>
                      </div>";
                    }
                } else {
                       $this->error = "<div class='join_error_msg'>
                      <img style='width:50px;' src='../images/icon/error_icon.png'>
                      <p>
                      <i class='fas fa-exclamation-triangle'></i>
                      Allow only English Letters And Numbers
                    </p>
                    <a href=''>Try Again</a>
                    </div>";
                }
            } else {
                $this->error = "<div class='join_error_msg'>
                  <img style='width:50px;' src='../images/icon/error_icon.png'>
                  <p>
                  <i class='fas fa-exclamation-triangle'></i>
                  Allow only English Letters And Numbers
                </p>
                <a href=''>Try Again</a>
                </div>";
            }
        } else {
            $this->error = "<div class='join_error_msg'>
            <img style='width:50px;' src='../images/icon/error_icon.png'>
            <p>
            <i class='fas fa-exclamation-triangle'></i>
            All Fields Required.
            </p>
            <a href=''>Try Again</a>
          </div>";
        }
    }

//Change Password Function
    public function Change_Password_Func($old_password,$new_password,$confirm_new_password){
        $connection=$this->Connection();
        $change_password_stmt = $connection->prepare("SELECT Username,Password FROM accounts WHERE Username='".$_SESSION['Username']."' AND Password= '$old_password'");
        $change_password_stmt->execute();
            if (!empty($old_password)){
                if (!empty($new_password)){
                    if (!empty($confirm_new_password)){
                        if (preg_match('/^[a-zA-Z0-9]+$/', $new_password)){
                            if (!empty($old_password) && !empty($new_password) && !empty($confirm_new_password)){
                                if ($new_password == $confirm_new_password){
                                    if (strlen($new_password) >=6 &&  strlen($new_password) <=26 ){
                                        if ($change_password_stmt->rowCount()>0) {
                                            $change_password_stmt = $connection->prepare("UPDATE accounts SET Password = '$new_password' WHERE Username='".$_SESSION['Username']."'");
                                            $change_password_stmt->execute();
                                            if (isset($change_password_stmt)){
                                                $this->succ = "<div class='join_error_msg succ'>
                                                 <img style='width:50px;' src='../images/icon/success.png'>
                                                 <p>
                                                 <i class='fas fa-exclamation-triangle'></i>
                                                 Password Changed Successfully.
                                                 </p>
                                                 <a href=''>Try Again</a>
                                               </div>";
                                            } else {
                                                $this->succ = "<div class='join_error_msg'>
                                                 <img style='width:50px;' src='../images/icon/error_icon.png'>
                                                 <p>
                                                 <i class='fas fa-exclamation-triangle'></i>
                                                 Unexpected Error.
                                                 </p>
                                                 <a href=''>Try Again</a>
                                               </div>";
                                            }
                                        } else {
                                            $this->error = "<div class='join_error_msg'>
                                            <img style='width:50px;' src='../images/icon/error_icon.png'>
                                            <p>
                                                <i class='fas fa-exclamation-triangle'></i>
                                                Your Current Password is Not Valid
                                            </p>
                                            <a href=''>Try Again</a>
                                        </div>";
                                        }
                                    } else {
                                        $this->error = "<div class='join_error_msg'>
                                            <img style='width:50px;' src='../images/icon/error_icon.png'>
                                            <p>
                                                <i class='fas fa-exclamation-triangle'></i>
                                                   [ Password ] Must Be At Least 6 To 26 Characters Long Characters
                                            </p>
                                            <a href=''>Try Again</a>
                                        </div>";
                                    }
                                } else {
                                    $this->error = "<div class='join_error_msg'>
                                    <img style='width:50px;' src='../images/icon/error_icon.png'>
                                    <p>
                                    <i class='fas fa-exclamation-triangle'></i>
                                        Password Does`t Match 
                                    </p>
                                    <a href=''>Try Again</a>
                                  </div>";
                                }
                            } else {
                                $this->error = "<div class='join_error_msg'>
                                    <img style='width:50px;' src='../images/icon/error_icon.png'>
                                    <p>
                                    <i class='fas fa-exclamation-triangle'></i>
                                        All Fields Required.  
                                    </p>
                                    <a href=''>Try Again</a>
                                  </div>";
                            }
                        } else {
                            $this->error = "<div class='join_error_msg'>
                            <img style='width:50px;' src='../images/icon/error_icon.png'>
                            <p>
                            <i class='fas fa-exclamation-triangle'></i>
                                Allow only English Letters And Numbers  
                            </p>
                            <a href=''>Try Again</a>
                          </div>";
                        }
                    } else {
                        $this->error = "<div class='join_error_msg'>
                        <img style='width:50px;' src='../images/icon/error_icon.png'>
                        <p>
                        <i class='fas fa-exclamation-triangle'></i>
                            Confirm New Password Is Required  
                        </p>
                        <a href=''>Try Again</a>
                      </div>";
                    }
                } else {
                    $this->error = "<div class='join_error_msg'>
                    <img style='width:50px;' src='../images/icon/error_icon.png'>
                    <p>
                    <i class='fas fa-exclamation-triangle'></i>
                        New Password Is Required  
                    </p>
                    <a href=''>Try Again</a>
                  </div>";
                }
            } else {
                $this->error = "<div class='join_error_msg'>
                <img style='width:50px;' src='../images/icon/error_icon.png'>
                <p>
                <i class='fas fa-exclamation-triangle'></i>
                    Old Password Is Required  
                </p>
                <a href=''>Try Again</a>
              </div>";
            }
    }

// Forgot Password Function
    public function Forgot_Password_func($username,$email,$rand){
        $connection=$this->Connection();
        $forgot_password_stmt = $connection->prepare("SELECT Username,Email FROM accounts WHERE Username=? AND Email=?");
        $forgot_password_stmt->execute(array($username,$email));
        if ($_SESSION['magic']==$rand){
            if (!empty($username)){
                if (!empty($email)){
                    if ($forgot_password_stmt->rowCount()>0) {
                        $forgot_password = $connection->prepare("SELECT Username ,Password FROM accounts WHERE Username='$username' AND Email='$email'");
                        $forgot_password->execute();
                        while ($query=$forgot_password->fetch(PDO::FETCH_BOTH)){
                            $username = $query['Username'];
                            $password = $query['Password'];
                        }
                        $this->succ = "<div class='join_error_msg succ'>
                        <img style='width:50px;' src='../images/icon/success.png'>
                        <p>
                            Username : [ <span style='color: red'>  $username  </span> ] Password : [ <span style='color: red'> $password </span> ] </p>
                        <a href=''>Try Again</a>
                    </div>";
                    } else {
                        $this->error = "<div class='join_error_msg'>
                        <img style='width:50px;' src='../images/icon/error_icon.png'>
                        <p>
                            <i class='fas fa-exclamation-triangle'></i>
                            Account Data Not Found
                        </p>
                        <a href=''>Try Again</a>
                    </div>";
                   }
                } else {
                    $this->error = "<div class='join_error_msg'>
                    <img style='width:50px;' src='../images/icon/error_icon.png'>
                    <p>
                    <i class='fas fa-exclamation-triangle'></i>
                        Email Is Required
                    </p>
                    <a href=''>Try Again</a>
                  </div>";
                }
            } else {
                $this->error = "<div class='join_error_msg'>
                <img style='width:50px;' src='../images/icon/error_icon.png'>
                <p>
                <i class='fas fa-exclamation-triangle'></i>
                    Username Is Required
                </p>
                <a href=''>Try Again</a>
              </div>";
            }
        } else {
            $this->error = "<div class='join_error_msg'>
                <img style='width:50px;' src='../images/icon/error_icon.png'>
                <p>
                <i class='fas fa-exclamation-triangle'></i>
                    Captcha Is Incorrect! .
                </p>
                <a href=''>Try Again</a>
              </div>";
        }
    }
}



$open_class = new functions_class();
if (isset($_POST['join_btn'])){
    $open_class->Join_Func($_POST['username'],$_POST['password'],$_POST['repassword'],$_POST['email'],$_POST['rand']);
}
if (isset($_POST['login_btn'])){
    $open_class->login_func($_POST['login_username'],$_POST['login_password']);
}
if(isset($_POST['change_btn'])){
    $open_class->Change_Password_Func($_POST['old_password'],$_POST['new_password'],$_POST['confirm_new_password']);
}
if (isset($_POST['fpass_btn'])){
    $open_class->Forgot_Password_func($_POST['username'],$_POST['email'],$_POST['rand']);
}
?>






