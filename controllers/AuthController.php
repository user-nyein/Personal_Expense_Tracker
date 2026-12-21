<?php
    session_start();
    require_once __DIR__.'/../config/db_connection.php';

    function emailExists($conn, $email){
        $stmt=$conn->prepare("Select userID from users where email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result= $stmt->get_result();
        $exists=$result->num_rows>0;
        $stmt->close();
        return $exists;
    }

    function validatePass($password){
        if(strlen($password)< 8){
            return "Password must contain at least 8 characters.";
        }
        if(!preg_match('/[A-Z]/',$password)){
            return "Password must contain at least one uppercase letter.";
        }
        if(!preg_match('/[a-z]/',$password)){
            return "Password must contain at least one lowercase letter.";
        }
        if(!preg_match('/[0-9]/',$password)){
            return "Password must contain at least one number.";
        }
        if(!preg_match('/[^a-zA-z0-9]/',$password)){
            return "Password must contain at least one special character.";
        }
        return null;
    }

    function validateAcc($conn, $username, $email, $password, $confirmPassword){
        $username=trim($username);
        $email=trim($email);

        if(strlen($username) < 2 || strlen($username) > 50) {
            return "Username must contain 2 to 50 characters.";
        }
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            return "Please enter a valid email address.";
        }
        
        $passError=validatePass($password);
        if($passError!==null){
            return $passError;
        }
        if($password!==$confirmPassword){
            return "Passwords do not match.";
        }

        if(emailExists($conn,$email)){
            return "This email is already registered.";
        }

        return null;
    }

    function registerUser($conn,$username, $email,$password, $confirmPassword,$typeID, $questionID, $answer){
        $username=trim($username);
        $email=trim($email);
        $answer=mb_strtolower(trim($answer),'UTF-8');

        $error=validateAcc($conn,$username,$email,$password,$confirmPassword);

        if($error!==null){
            return $error;
        }

        if($typeID<=0 || $questionID<=0 || $answer==''){
            return "Please complete all account setup fields.";
        }

        $stmt=$conn->prepare("Select typeID from usertypes where typeID=?");
        $stmt->bind_param("i",$typeID);
        $stmt->execute();
        $result=$stmt->get_result();
        $validType=$result->num_rows>0;
        $stmt->close();

        $stmt=$conn->prepare("select questionID from securityquestions where questionID=?");
        $stmt->bind_param("i",$questionID);
        $stmt->execute();
        $result=$stmt->get_result();
        $validQues=$result->num_rows>0;
        $stmt->close();

        if(!$validType || !$validQues){
            return "Invalid user type or security question.";
        }

        $hashedPass = password_hash($password,PASSWORD_DEFAULT);
        $hashedAns = password_hash($answer,PASSWORD_DEFAULT);
        $roleID=  2;

        $sql= "Insert into users (userName, email, password, security_answer, securityQuestion_id, type_id, role_id)
                values (?, ?, ?, ?, ?, ?, ?)";

        try{
            $stmt=$conn->prepare($sql);
            $stmt->bind_param("ssssiii", $username, $email, $hashedPass, $hashedAns, $questionID, $typeID, $roleID);
            $stmt->execute();
            $stmt->close();
            return null;
        }
        catch(mysqli_sql_exception $e){
            if($e->getCode()==1062){
                return "This email is already registered.";                
            }

            error_log($e->getMessage());
            return "Registration failed. Please try again.";
        }
    }


    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $action = $_POST['action'] ?? '';
        $username = trim($_POST['username']?? '');
        $email = trim($_POST['email']?? '');
        $password = $_POST['upass']?? '';
        $confirmPassword = $_POST['con_upass']?? '';

        if($action === 'check_account'){
            header('Content-Type: application/json');
            try{
                $error = validateAcc($conn, $username, $email, $password, $confirmPassword);
                echo json_encode([
                    'success' => $error === null, 
                    'message' => $error ]);
            }
            catch(mysqli_sql_exception $e){
                error_log($e->getMessage());
                http_response_code(500);
                echo json_encode([
                    'success'=> false, 
                    'message' => 'Unable to check account details.'
                ]);
            }
            exit;
        }

        if($action === 'register'){
            $typeID = filter_var($_POST['user_type']?? null, FILTER_VALIDATE_INT) ?:0;
            $questionID = filter_var($_POST['security_question']?? null, FILTER_VALIDATE_INT)?: 0;
            $answer = $_POST['secret_answer']?? '';

            try{
                $error = registerUser($conn, $username, $email, $password, $confirmPassword, $typeID, $questionID, $answer);
            }
            catch(mysqli_sql_exception $e){
                error_log($e->getMessage());
                $error = "Registration failed. Please try again.";
            }

            if($error !== null){
                $_SESSION['registration_error'] = $error;
                header('Location: ../views/auth/register.php');
                exit;
            }

            $_SESSION['success_message'] = "Account created successfully. Please log in.";
            header('Location: ../views/auth/login.php');
            exit;
        }


        if($action == 'login'){
            $email = $_POST['email']?? '';
            $password = $_POST['upass']?? '';

            $error = loginUser($conn, $email, $password);
            if($error !== null){
                $_SESSION['login_error'] = $error;
                header('Location: ../views/auth/login.php');
                exit;
            }
            header('Location: ../views/user/dashboard.php');
        }

    }


    function loginUser($conn, $email, $password){
        $email = trim($email);

        if($email === '' || $password === ''){
            return "Please enter your email and password.";
        }

        $sql = "SELECT userID, userName, password, role_id, failed_attempt, lockout_until, (lockout_until > NOW()) AS is_locked FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if(!$user){
            return "Invalid email or password.";
        }
        $userID = $user['userID'];

        if($user['is_locked']){
            $_SESSION['login_locked_until'] = strtotime($user['lockout_until']);
        }

        if($user['lockout_until'] !== null){
            $stmt = $conn->prepare("UPDATE users SET failed_attempt = 0, lockout_until = NULL WHERE userID = ?");
            $stmt->bind_param("i", $userID);
            $stmt->execute();
            $stmt->close();
            $user['failed_attempt'] = 0;
        } 

        if(!password_verify($password, $user['password'])){
            $attempts = $user['failed_attempt'] +1;

            if($attempts >= 5){
                $stmt = $conn->prepare("UPDATE users SET failed_attempt = 5, lockout_until = DATE_ADD(NOW(),INTERVAL 15 MINUTE) WHERE userID =?");
                $stmt->bind_param("i", $userID);
                $stmt->execute();
                $stmt->close();

                $stmt = $conn->prepare("SELECT lockout_until FROM users WHERE userID=?");
                $stmt->bind_param("i", $userID);
                $stmt->execute();
                $lockout = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                $_SESSION['login_locked_until'] = strtotime($lockout['lockout_until']);

                return "Your account is temporarily locked.";
            }

            $stmt = $conn->prepare("UPDATE users SET failed_attempt =? WHERE userID=?");
            $stmt->bind_param("ii", $attempts, $userID);
            $stmt->execute();
            $stmt->close();

            return "Invalid email or password. Please try again.";
        }

        if($user['role_id'] !=2){
            return "Please use the administration login page.";
        }

        $stmt = $conn->prepare("UPDATE users SET failed_attempt =0, lockout_until=NULL WHERE userID=?");
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $stmt->close();

        session_regenerate_id(true);
        $_SESSION['userID'] = $userID;
        $_SESSION['userName'] = $user['userName'];
        $_SESSION['role_id'] = $user['role_id'];
        return null;
    }
?>
