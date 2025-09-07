<!-- Ali Radwan MyConquer -->

<?php

    class DBConnect{
    public $DB_HOSTNAME     = '127.0.0.1';
    public $SERVER_PORT     = '9961';
    public $DB_USERNAME     = 'root';
    public $DB_PASSWORD     = 'kimolove';
    public $DB_NAME         = 'kimo';
    public $OPTION          = array
    (
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
    );
    public $servername='MyConquer';

  //Vote Link
    public $Voteinglink='https://www.xtremetop100.com/in.php?site=1132377617';// Link Voting For Your Server [ From Top100 ]

// Patch Links

    public $P_MediaFire='https://www.mediafire.com/file/fz50tdrp94zl4mf/MyPatch7830.7z/file';
    public $P_Mega='https://www.mediafire.com/file/wwyk8ozkntgzfe5/MyPatch7830.7z/file';
    public $P_GoogleDdrive='https://www.mediafire.com/file/fz50tdrp94zl4mf/MyPatch7830.7z/file';
    public $P_DirectLink='https://www.mediafire.com/file/fz50tdrp94zl4mf/MyPatch7830.7z/file';
  // Client Links

    public $C_MediaFire='https://www.mediafire.com/file/qpwkh7ldlz8owkw/MyConquerV7830+3.0.7z/file';
    public $C_Mega='https://www.mediafire.com/file/qpwkh7ldlz8owkw/MyConquerV7830+3.0.7z/file';
    public $C_GoogleDdrive='https://www.mediafire.com/file/qpwkh7ldlz8owkw/MyConquerV7830+3.0.7z/file';
    public $C_DirectLink='https://www.mediafire.com/file/qpwkh7ldlz8owkw/MyConquerV7830+3.0.7z/file';

    public $Phone='01025809644';//Phone Number

    public $y="https://www.facebook.com/ali.radwan.khalifa/?locale=ar_AR";

    public $connect_func;
    public function Connection(){

      try{
        $this->connect_func = new PDO(
            "mysql:host=$this->DB_HOSTNAME;
            dbname=$this->DB_NAME",
            $this->DB_USERNAME,
            $this->DB_PASSWORD,
            $this->OPTION);
      }     catch(PDOException $error){
            echo 'Your Connection Is Wrong' . $error->getMessage();

      }

      return $this->connect_func;
    }





  }

$open_DB_Class=new DBConnect();
$open_DB_Class->SERVER_PORT;
?>

