// <!--<![CDATA[-->
	
	var initClass = "";
	
	function showMenu( el )
	{
		
		el.className = ( el.className == "act closed" ) ? "act open" : "open act";
	
	}
	
	function hideMenu( el )
	{
		el.className = ( el.className == "act open" ) ? "act closed" : "closed";
	}

// <!--]]>-->