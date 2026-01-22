<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AiF_acade.php');

/**
 * @access public
 * @author pc
 * @package CRS.AppLogic
 */
class Student {
	private $_iD;
	private $_name;
	/**
	 * @AssociationType CRS.AppLogic.AiF acade
	 */
	public $_aStudent;

	/**
	 * @access public
	 */
	public function getID() {
		return $this->_iD;
	}

	/**
	 * @access public
	 * @param aID
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setID($aID) {
		$this->_iD = $aID;
	}

	/**
	 * @access public
	 */
	public function getAttribute() {
		// Not yet implemented
	}

	/**
	 * @access public
	 * @param aAttribute
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setAttribute($aAttribute) {
		// Not yet implemented
	}

	/**
	 * @access public
	 * @return Coures
	 * @ReturnType Coures
	 */
	public function addcourse() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function operation() {
		// Not yet implemented
	}
}



?>