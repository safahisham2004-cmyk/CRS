<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AlFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.AppLogic
 */
class AuthManager {
	private $_userData;
	/**
	 * @AssociationType CRS.AppLogic.AlFacade
	 */
	public $_a_Auth_Manager;

	/**
	 * @access public
	 */
	public function getUserData() {
		return $this->_userData;
	}

	/**
	 * @access public
	 * @param aUserData
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setUserData($aUserData) {
		$this->_userData = $aUserData;
	}
	public function register($username, $password) { ... }

    public function login($username, $password) { ... }

}
?>