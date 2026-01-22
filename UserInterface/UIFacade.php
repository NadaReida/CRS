<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AiF_acade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/Dbfacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/UserInterface/option_Screen.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/UserInterface/EntryScreen.php');

/**
 * @access public
 * @author pc
 * @package CRS.UserInterface
 */
class UIFacade {
	/**
	 * @AssociationType CRS.AppLogic.AiF acade
	 * @AssociationKind Aggregation
	 */
	public $_an_AIF_acade;
	/**
	 * @AssociationType CRS.Database.Dbfacade
	 * @AssociationKind Aggregation
	 */
	public $_aDbf_acade;
	/**
	 * @AssociationType CRS.UserInterface.option Screen
	 * @AssociationKind Aggregation
	 */
	public $_anOptionScreen;
	/**
	 * @AssociationType CRS.UserInterface.EntryScreen
	 * @AssociationKind Aggregation
	 */
	public $_anEntryScreen;
}
?>