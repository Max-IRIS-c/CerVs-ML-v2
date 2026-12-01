<?php 

    include('./class/locationObject.php');
	include('../variables.php');
	include('../heade.php');
	include('../fonctionReservation.php');
	setlocale(LC_TIME, 'fra_fra');
	
	$selectedStart = !empty($_GET['start']) ? $_GET['start'] : date('Y-m-d');
	$selectedEnd   = !empty($_GET['end'])   ? $_GET['end']   : null;

	if (!empty($_POST)) {
		$start = new DateTime($_POST['debut']);
		$end   = new DateTime($_POST['fin']);
	} else {
		$start = new DateTime($selectedStart);
		$end   = $selectedEnd
			? new DateTime($selectedEnd)
			: (clone $start)->modify('+10 weeks');
	}
	include('./planning-header.php');
	
	$allObjects = LocationObject::getAllCerebral();
	LocationObject::displayPlanningTable($allObjects, $start, $end);
	?>
	<style>
	.separator{
		background-color: black;
		width: 10px;
	}
	th
	{
		padding: 7px;
		width: 150px;
		text-align: center;
	}
	.month{
		background-color: #5377b2;
	}
	td
	{
		width: 150px;
		height: 3em;
		text-align: center;
		border: 1px dotted #5083c1;
	}

	.reservation
	{
		margin-left: auto;
		margin-right: auto;
		width: 100%;
	}

	#debute
	{
		margin-right: 5em;
	}

	#boutonBusLogement
	{
		display: flex;
		flex-direction: row;
		justify-content: center;
		font-weight: bold;
	}
	.week{
		text-align: left;
	}
</style>