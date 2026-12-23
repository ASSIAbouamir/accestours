<?php

require_once __DIR__ . '/config.php';

class DAO {

    function __construct() {
    }

    private $pdo = null;

    function connexion() {
        if ( $this->pdo === null ) {
            $this->pdo = new PDO(
                config( 'DB_DSN', 'mysql:host=localhost;dbname=trp;charset=utf8mb4' ),
                config( 'DB_USER', 'root' ),
                config( 'DB_PASSWORD' ),
                [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ]
            );
        }
        return $this->pdo;
    }

    function isUser( $login, $passe ) {
        $user = $this->checkPassword( (string) $login, (string) $passe );
        if ( $user === null ) {
            return false;
        }

        if ( session_status() !== PHP_SESSION_ACTIVE ) {
            session_start();
        }
        session_regenerate_id( true );
        foreach ( [ 'email', 'id', 'nom', 'prenom', 'job', 'photo', 'paragraphe' ] as $field ) {
            $_SESSION[$field] = $user[$field];
        }
        return true;
    }

    /**
     * Returns the user when the password is right, null otherwise.
     * Passwords still stored in plain text are accepted once, then hashed.
     */
    function checkPassword( string $email, string $password ): ?array {
        $pdostat = $this->connexion()->prepare( "select * from users where email=:email" );
        $pdostat->execute( array( ":email" => $email ) );
        $user = $pdostat->fetch( PDO::FETCH_ASSOC );
        if ( !$user ) {
            return null;
        }

        $stored = $user['password'];
        $isHashed = password_get_info( $stored )['algoName'] !== 'unknown';
        $valid = $isHashed ? password_verify( $password, $stored ) : hash_equals( $stored, $password );
        if ( !$valid ) {
            return null;
        }

        if ( !$isHashed || password_needs_rehash( $stored, PASSWORD_DEFAULT ) ) {
            $update = $this->connexion()->prepare( "update users set password=:password where id=:id" );
            $update->execute( array( ":password" => password_hash( $password, PASSWORD_DEFAULT ), ":id" => $user['id'] ) );
        }
        unset( $user['password'] );
        return $user;
    }

    function getUserByID($id) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("select * from users where id=:id");
        $pdostat->execute(array(":id"=> $id));
        return $pdostat->fetch();
    }

    function getChildList() {
        $pdo = $this->connexion();
      $pdostat = $pdo->prepare( "select * from childs where childs.parentID=:id");
        $pdostat->execute( array( ":id"=> $_SESSION['id']) ) ;
        $listChilds = $pdostat->fetchAll();
        if ( $listChilds ) {
            return $listChilds;
        } else {
            return [];
        }
    }

    /** Returns a child of the connected parent. Other families' children are never returned. */
    function getChildByID($id) {
        $pdostat = $this->connexion()->prepare( "select * from childs where id=:id and parentID=:parent" );
        $pdostat->execute( array( ":id"=> $id, ":parent"=> $_SESSION['id'] ?? 0 ) );
        $child = $pdostat->fetch();
        if ( !$child ) {
            header( "location:listChilds.php" );
            exit;
        }
        return $child;
    }

    function getPlanning($day) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("select * from activities where activities.day=:day");
        $pdostat->execute( array(":day"=> $day));
        $child = $pdostat->fetchAll();
        if ( $child ) {
            return $child;
        } else {
            header("location:planning.php");
        }
    }

    /*

    function listerREG() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from mon  " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['prem'], $res['sec'], $res['thir'], $res['qua'], $res['place']];
        }
        return $lster;
    }

    function listerREG1() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from friday  " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['prem'], $res['sec'], $res['thir'], $res['qua'], $res['place']];
        }
        return $lster;
    }

    function listerREG2() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from sat  " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['prem'], $res['sec'], $res['thir'], $res['qua'], $res['place']];
        }
        return $lster;
    }

    function listerREG3() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from sunday  " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['prem'], $res['sec'], $res['thir'], $res['qua'], $res['place']];
        }
        return $lster;
    }

    function listerREG4() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from thir  " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['prem'], $res['sec'], $res['thir'], $res['qua'], $res['place']];
        }
        return $lster;
    }

    function listerREG5() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from tus  " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['prem'], $res['sec'], $res['thir'], $res['sat'], $res['place']];
        }
        return $lster;
    }

    function listerREG6() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from wed  " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['prem'], $res['sec'], $res['thir'], $res['qua'], $res['place']];
        }
        return $lster;
    }

    function liste() {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare( "select * from child " ) ;
        $pdostat->execute() ;
        $lster = [];
        while( $res = $pdostat->fetch() ) {
            $lster[] = [$res['bruyant'], $res['curieux'], $res['créativité'], $res['L’égocentrisme'], $res['Esprit d’équipe'], $res['concentration'], $res['Leader'], $res['Capable'], $res['Actif'], $res['Aidant']];
        }

        return $lster;
    }

    function sentMessage() {
        $pdo = $this->connexion;
        echo "connctd";
        echo"connected";
        $pdostat = $pdo->prepare( "insert into carnet messenger (?,?,?,?,?) " ) ;
        $pdostat->execute( array( $mesg, $id, $unamae ) ) ;
        $lster = [];
    }
    */

    // ----------------------------------------------------
    // MESSAGING
    // ----------------------------------------------------
    function saveMessage($sender_id, $receiver_id, $message_text) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (:sender, :receiver, :text)");
        return $pdostat->execute(array(":sender" => $sender_id, ":receiver" => $receiver_id, ":text" => $message_text));
    }

    function getMessagesBetween($user_id_1, $user_id_2) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("SELECT * FROM messages WHERE (sender_id = :u1 AND receiver_id = :u2) OR (sender_id = :u2 AND receiver_id = :u1) ORDER BY sent_at ASC");
        $pdostat->execute(array(":u1" => $user_id_1, ":u2" => $user_id_2));
        return $pdostat->fetchAll();
    }

    // ----------------------------------------------------
    // NOTIFICATIONS
    // ----------------------------------------------------
    function saveNotification($user_id, $title, $message) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (:uid, :title, :msg)");
        return $pdostat->execute(array(":uid" => $user_id, ":title" => $title, ":msg" => $message));
    }

    function getUnreadNotifications($user_id) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("SELECT * FROM notifications WHERE user_id = :uid AND is_read = FALSE ORDER BY created_at DESC");
        $pdostat->execute(array(":uid" => $user_id));
        return $pdostat->fetchAll();
    }

    function markNotificationsAsRead($user_id) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE user_id = :uid");
        return $pdostat->execute(array(":uid" => $user_id));
    }

    // ----------------------------------------------------
    // GALLERY
    // ----------------------------------------------------
    function saveMedia($progId, $media_path, $media_type, $day_index) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("INSERT INTO gallery (progId, media_path, media_type, day_index) VALUES (:prog, :path, :type, :day)");
        return $pdostat->execute(array(":prog" => $progId, ":path" => $media_path, ":type" => $media_type, ":day" => $day_index));
    }

    function getGalleryByProgramAndDay($progId, $day_index) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("SELECT * FROM gallery WHERE progId = :prog AND day_index = :day ORDER BY created_at DESC");
        $pdostat->execute(array(":prog" => $progId, ":day" => $day_index));
        return $pdostat->fetchAll();
    }

    // ----------------------------------------------------
    // DAILY LOGS
    // ----------------------------------------------------
    function saveDailyLog($progId, $day_index, $summary_text) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("INSERT INTO daily_logs (progId, day_index, summary_text) VALUES (:prog, :day, :text) ON DUPLICATE KEY UPDATE summary_text = :text");
        return $pdostat->execute(array(":prog" => $progId, ":day" => $day_index, ":text" => $summary_text));
    }

    function getDailyLogByProgramAndDay($progId, $day_index) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("SELECT * FROM daily_logs WHERE progId = :prog AND day_index = :day");
        $pdostat->execute(array(":prog" => $progId, ":day" => $day_index));
        return $pdostat->fetch();
    }

    // ----------------------------------------------------
    // CHILD EVALUATIONS
    // ----------------------------------------------------
    function saveChildEvaluation($child_id, $participation, $discipline, $respect, $autonomy, $team_spirit, $date) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("INSERT INTO child_evaluations (child_id, participation, discipline, respect, autonomy, team_spirit, evaluation_date) VALUES (:cid, :part, :disc, :resp, :auto, :team, :date)");
        return $pdostat->execute(array(
            ":cid" => $child_id,
            ":part" => $participation,
            ":disc" => $discipline,
            ":resp" => $respect,
            ":auto" => $autonomy,
            ":team" => $team_spirit,
            ":date" => $date
        ));
    }

    function getChildEvaluationsHistory($child_id) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("SELECT * FROM child_evaluations WHERE child_id = :cid ORDER BY evaluation_date ASC");
        $pdostat->execute(array(":cid" => $child_id));
        return $pdostat->fetchAll();
    }

    // ----------------------------------------------------
    // LIVE STATUS & HEALTH
    // ----------------------------------------------------
    function updateChildStatus($child_id, $state, $temp, $meds, $appetit, $sommeil, $allergies, $incidents) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("UPDATE childs SET current_state = :state, last_state_update = NOW(), health_temp = :temp, health_meds = :meds, health_appetit = :appetit, health_sommeil = :sommeil, allergies = :allergies, incidents = :incidents WHERE id = :cid");
        return $pdostat->execute(array(
            ":state" => $state,
            ":temp" => $temp,
            ":meds" => $meds,
            ":appetit" => $appetit,
            ":sommeil" => $sommeil,
            ":allergies" => $allergies,
            ":incidents" => $incidents,
            ":cid" => $child_id
        ));
    }

    // ----------------------------------------------------
    // PRESENCE / QR CODE POINTING
    // ----------------------------------------------------
    function updateParticipantPresence($child_id, $prog_id, $checked_departure, $checked_arrival) {
        $pdo = $this->connexion();
        $pdostat = $pdo->prepare("UPDATE participants SET checked_departure = :dep, checked_arrival = :arr WHERE childId = :cid AND progId = :pid");
        return $pdostat->execute(array(
            ":dep" => $checked_departure,
            ":arr" => $checked_arrival,
            ":cid" => $child_id,
            ":pid" => $prog_id
        ));
    }
}

?>