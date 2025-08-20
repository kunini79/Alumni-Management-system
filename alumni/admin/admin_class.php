<?php
session_start();
ini_set('display_errors', 1);

Class Action {
	private $db;

	public function __construct() {
		ob_start();
		include 'db_connect.php';
		$this->db = $conn;
	}
	function __destruct() {
		$this->db->close();
		ob_end_flush();
	}

	function login(){
		extract($_POST);
		$stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
		$stmt->bind_param("s", $username);
		$stmt->execute();
		$result = $stmt->get_result();
		if($result->num_rows > 0){
			$data = $result->fetch_array();
			if(password_verify($password, $data['password'])){
				foreach ($data as $key => $value) {
					if($key != 'password' && !is_numeric($key))
						$_SESSION['login_'.$key] = $value;
				}
				if($_SESSION['login_type'] != 1){ // Not an admin
					foreach ($_SESSION as $key => $value) { unset($_SESSION[$key]); }
					return 2;
				}
				return 1;
			}
		}
		return 3;
	}

	function login2(){
	extract($_POST);
	
	// THIS IS THE FIX:
	// It now correctly uses the 'username' variable from the login form.
	$username_to_check = $username;

	$stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
	$stmt->bind_param("s", $username_to_check);
	$stmt->execute();
	$result = $stmt->get_result();

	if($result->num_rows > 0){
		$data = $result->fetch_array();
		if(password_verify($password, $data['password'])){
			// Password is correct, now proceed
			foreach ($data as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}

			if(isset($_SESSION['login_alumnus_id']) && $_SESSION['login_alumnus_id'] > 0){
				$bio_stmt = $this->db->prepare("SELECT * FROM alumnus_bio WHERE id = ?");
				$bio_stmt->bind_param("i", $_SESSION['login_alumnus_id']);
				$bio_stmt->execute();
				$bio = $bio_stmt->get_result();
				if($bio->num_rows > 0){
					$_SESSION['bio'] = $bio->fetch_array();
				}
			}

			// Now it correctly checks the status
			if(!isset($_SESSION['bio']['status']) || $_SESSION['bio']['status'] != 1){
				// If status is not 1 (verified), clear the session and return 2
				session_destroy();
				return 2; // This will trigger the "Account not verified" message
			}
			
			// If status is 1, login is successful
			return 1;
		}
	}
	
	// If the username was not found OR the password_verify failed, return 3
	return 3;
}

	function logout(){
		session_destroy();
		header("location:login.php");
	}

	function logout2(){
		session_destroy();
		header("location:../index.php");
	}

	function save_user(){
		extract($_POST);
		// Note: id might not be set for new users, default to 0
		$id = isset($id) ? $id : 0;

		$check_stmt = $this->db->prepare("SELECT * FROM users WHERE username = ? AND id != ?");
		$check_stmt->bind_param("si", $username, $id);
		$check_stmt->execute();
		if($check_stmt->get_result()->num_rows > 0){
			$check_stmt->close();
			return 2; // Duplicate username
		}
		$check_stmt->close();
		
		if(empty($id)){
			$hashed_password = password_hash($password, PASSWORD_BCRYPT);
			$stmt = $this->db->prepare("INSERT INTO users (name, username, password, type) VALUES (?, ?, ?, ?)");
			$stmt->bind_param("sssi", $name, $username, $hashed_password, $type);
			if($stmt->execute()) return 1;
		}else{
			$sql = "UPDATE users SET name = ?, username = ?, type = ?";
			$types = "ssi";
			$params = [$name, $username, $type];
			if(!empty($password)){
				$hashed_password = password_hash($password, PASSWORD_BCRYPT);
				$sql .= ", password = ?";
				$types .= "s";
				$params[] = $hashed_password;
			}
			$sql .= " WHERE id = ?";
			$types .= "i";
			$params[] = $id;
			$stmt = $this->db->prepare($sql);
			// Use call_user_func_array to bind params dynamically
			$stmt->bind_param($types, ...$params);
			if($stmt->execute()) return 1;
		}
	}

	function delete_user(){
		extract($_POST);
		$stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
		$stmt->bind_param("i", $id);
		$stmt->execute();
		if($stmt->affected_rows > 0) return 1;
	}
	
	function signup(){
		extract($_POST);
		$stmt_check = $this->db->prepare("SELECT id FROM users WHERE username = ?");
		$stmt_check->bind_param("s", $email);
		$stmt_check->execute();
		if($stmt_check->get_result()->num_rows > 0){
			$stmt_check->close();
			return 2;
		}
		$stmt_check->close();

		$hashed_password = password_hash($password, PASSWORD_BCRYPT);
		$name = $firstname . ' ' . $lastname;
		$type = 3;

		$stmt_user = $this->db->prepare("INSERT INTO users (name, username, password, type) VALUES (?, ?, ?, ?)");
		$stmt_user->bind_param("sssi", $name, $email, $hashed_password, $type);
		if(!$stmt_user->execute()){ return "Error: " . $stmt_user->error; }
		$uid = $stmt_user->insert_id;
		$stmt_user->close();

		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id', 'password', 'img')) && !is_numeric($k)){
				$sanitized_v = $this->db->real_escape_string($v);
				if(empty($data)){ $data .= " $k = '$sanitized_v' "; } 
				else { $data .= ", $k = '$sanitized_v' "; }
			}
		}
		
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			move_uploaded_file($_FILES['img']['tmp_name'],'../assets/uploads/'. $fname);
			$data .= ", avatar = '$fname' ";
		}
		
		$save_alumni = $this->db->query("INSERT INTO alumnus_bio set $data ");
		if($save_alumni){
			$aid = $this->db->insert_id;
			$this->db->query("UPDATE users set alumnus_id = $aid where id = $uid ");
			$login = $this->login2(); 
			if($login == 1 || $login == 2) return 1;
		}
		return 'An error occurred while creating alumni profile.';
	}

	function save_alumni(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','img')) && !is_numeric($k)){
				$v = $this->db->real_escape_string($v);
				if(empty($data)){ $data .= " $k='$v' "; }
				else{ $data .= ", $k='$v' "; }
			}
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO alumnus_bio set $data");
			$id = $this->db->insert_id;
		}else{
			$save = $this->db->query("UPDATE alumnus_bio set $data where id = $id");
		}
		if($save){
			if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
				$fname = $id.'_avatar.jpg';
				$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
				$this->db->query("UPDATE alumnus_bio set avatar = '$fname' where id = ".$id);
			}
			return 1;
		}
	}

	function delete_alumni(){
		extract($_POST);
		$user_query = $this->db->prepare("SELECT id FROM users WHERE alumnus_id = ?");
		$user_query->bind_param("i", $id);
		$user_query->execute();
		$result = $user_query->get_result();
		if($result->num_rows > 0){
			$user_id = $result->fetch_assoc()['id'];
			$this->db->query("DELETE FROM forum_comments WHERE user_id = ".$user_id);
			$this->db->query("DELETE FROM forum_topics WHERE user_id = ".$user_id);
			$this->db->query("DELETE FROM event_commits WHERE user_id = ".$user_id);
			$this->db->query("DELETE FROM users WHERE id = ".$user_id);
		}
		$stmt_bio = $this->db->prepare("DELETE FROM alumnus_bio WHERE id = ?");
		$stmt_bio->bind_param("i", $id);
		$stmt_bio->execute();
		if($stmt_bio->affected_rows > 0) return 1;
	}

	function verify_alumni(){
		extract($_POST);
		$stmt = $this->db->prepare("UPDATE alumnus_bio SET status = 1 WHERE id = ?");
		$stmt->bind_param("i", $id);
		if($stmt->execute()) return 1;
	}
    
    // ... all other functions like save_course, delete_career, etc. should also be placed here ...
}
?>