<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/DbFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.Database
 */
class User {
	private $_userld;
	private $_name;
	private $_email;
	private $_password;
	/**
	 * @AssociationType CRS.Database.DbFacade
	 */
	public $_aUser;

	/**
	 * @access public
	 */
	public function getUserld() {
		return $this->_userld;
	}

	/**
	 * @access public
	 * @param aUserld
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setUserld($aUserld) {
		$this->_userld = $aUserld;
	}

	/**
	 * @access public
	 */
	public function getName() {
		return $this->_name;
	}

	/**
	 * @access public
	 * @param aName
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setName($aName) {
		$this->_name = $aName;
	}

	/**
	 * @access public
	 */
	public function getEmail() {
		return $this->_email;
	}

	/**
	 * @access public
	 * @param aEmail
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setEmail($aEmail) {
		$this->_email = $aEmail;
	}

	/**
	 * @access public
	 */
	public function getPassword() {
		return $this->_password;
	}

	/**
	 * @access public
	 * @param aPassword
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setPassword($aPassword) {
		$this->_password = $aPassword;
	}
	/**
     * Save User
     */
    public function saveUser() {
        // محاكاة حفظ المستخدم
        return true;
    }

    /**
     * Update User
     */
    public function updateUser($username, $password) {
        $this->_username = $username;
        $this->_password = $password;

        return true;
    }

    /**
     * Delete User
     */
    public function deleteUser() {
        // محاكاة حذف المستخدم
        $this->_username = null;
        $this->_password = null;

        return true;
    }
}
?>