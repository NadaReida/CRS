<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/Dbfacade.php');

/**
 * @access public
 * @author pc
 * @package CRS.Database
 */
class DbConnection {
	private $_connection;
	private $_attribute;
	/**
	 * @AssociationType CRS.Database.Dbfacade
	 */
	public $_aDbconnction;

	/**
	 * @access public
	 */
	public function getConnection() {
		return $this->_connection;
	}

	/**
	 * @access public
	 * @param aConnection
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setConnection($aConnection) {
		$this->_connection = $aConnection;
	}

	/**
	 * @access public
	 */
	public function getAttribute() {
		return $this->_attribute;
	}

	/**
	 * @access public
	 * @param aAttribute
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setAttribute($aAttribute) {
		$this->_attribute = $aAttribute;
	}
}


$conn = new mysqli("localhost", "root", "", "crs_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>