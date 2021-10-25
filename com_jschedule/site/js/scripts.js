

jQuery(document).ready(function() {

	// Initialize the datepicker
	const weekend = [0, 6];
	const initDate = new Date(new Date().toDateString());
	if (weekend.includes(initDate.getDay())) {
		var offset = Math.abs(initDate.getDay() - 7) % 7;
		initDate.setDate(initDate.getDate() + offset + 1);
	}
	flatpickr.localize(flatpickr.l10ns.de);
	var config = {
		dateFormat: "d.m.Y",
		weekNumbers: true,
		defaultDate: initDate,
		minDate: new Date().setDate(new Date().getDate() - 7),
		maxDate: new Date().setDate(new Date().getDate() + 7),
		disable: [
			function (date) {
				// return true to disable / disable weekend
				return (date.getDay() === 0 || date.getDay() === 6);
			}
		]
	};
	jQuery(".flatpickr").flatpickr(config);

	jQuery("#btnSubmit").on("click", function() {
		var $this 		= jQuery("#btnSubmit"); //submit button selector using ID
        var $caption    = $this.html();// We store the html content of the submit button
        var form 		= "#form"; //defined the #form ID
		var formData 	= jQuery(form).serializeArray(); //serialize the form into array
		var route 		= jQuery(form).attr('action'); //get the route using attribute action

        // Ajax config
		jQuery.ajax({
	        type: "POST", //we are using POST method to submit the data to the server side
	        url: route, // get the route value
	        data: formData, // our serialized array data for server side
	        beforeSend: function () {//We add this before send to disable the button once we submit it so that we prevent the multiple click
	            $this.attr('disabled', true).html("Processing...");
	        },
	        success: function (response) {//once the request successfully process to the server side it will return result here
	            $this.attr('disabled', false).html($caption);
	            // We will display the result using alert
	            alert(response);
	        },
	        error: function (XMLHttpRequest, textStatus, errorThrown) {
	        	// You can put something here if there is an error from submitted request
	        }
	    });
	}); 

	function searchHere() {
		var mapBounds = getMapBounds();
		var token = jQuery("#token").attr("name");
		jQuery.ajax({
			data: { [token]: "1", task: "mapsearch", format: "json", mapBounds: mapBounds },
			success: function (result, status, xhr) { alert('got it'); },
			error: function () { console.log('ajax call failed'); },
		});
	}
});