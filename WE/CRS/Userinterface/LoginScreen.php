<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/UiFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.Userinterface
 */
class LoginScreen {
	/**
	 * @AssociationType CRS.Userinterface.UiFacade
	 */
	public $_an_LoginScreen;
}
/**
	 * @var string
	 */
	private $_username;

	/**
	 * @var string
	 */
	private $_password;

	/**
	 * @access public
	 */
	public function displayLoginForm() {
		return true;
	}

	/**
	 * @access public
	 */
	public function submitLoginData($username, $password) {
		$this->_username = $username;
		$this->_password = $password;

		// إرسال البيانات إلى UiFacade
		return $this->_an_LoginScreen->login($this->_username, $this->_password);
	}
?>