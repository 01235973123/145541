function submitOsbSearchForm(moduleId, force_selection)
{
	if(force_selection == 1)
	{
		var show_venue = document.getElementById('show_venue').value;
		if(show_venue == 1)
		{
			var vid_value = document.getElementById('vid_' + moduleId).value;
			if(vid_value == '')
			{
				alert(document.getElementById("venue_required").value);
				document.getElementById('vid_' + moduleId).focus();
				return false;
			}
		}
		var show_category = document.getElementById('show_category').value;
		if(show_category == 1)
		{
			var category_id_value = document.getElementById('category_id_' + moduleId).value;
			if(category_id_value == '')
			{
				alert(document.getElementById("category_required").value);
				document.getElementById('category_id_' + moduleId).focus();
				return false;
			}
		}
		var show_service = document.getElementById('show_service').value;
		if(show_service == 1)
		{
			var sid_value = document.getElementById('sid_' + moduleId).value;
			if(sid_value == '')
			{
				alert(document.getElementById("service_required").value);
				document.getElementById('sid_' + moduleId).focus();
				return false;
			}
		}
		var show_employee = document.getElementById('show_employee').value;
		if(show_employee == 1)
		{
			var employee_id_value = document.getElementById('employee_id_' + moduleId).value;
			if(employee_id_value == '')
			{
				alert(document.getElementById("employee_required").value);
				document.getElementById('employee_id_' + moduleId).focus();
				return false;
			}
		}
		

		var show_date = document.getElementById('show_date').value;
		if(show_date == 1)
		{
			var date_value = document.getElementById('selected_date_' + moduleId).value;
			if(date_value == '')
			{
				alert(document.getElementById("date_required").value);
				document.getElementById('selected_date_' + moduleId).focus();
				return false;
			}
		}
	}
	document.getElementById('osbsearchform' + moduleId).submit();
}