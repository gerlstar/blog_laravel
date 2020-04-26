console.clear();

$(document).ready(function() {
	// alert('777')
	var prepend = '/api/v1/';
	
	/***** CITY SUBMIT ****/
	$('#cities').change(function(e) {
		var str = "";
		str = $("#cities option:selected").val();

		$("ul#display_people").html("");

		$.get(prepend + "cities/" + str + "/peoples", function(res) {
			console.info(res.data);
			var people = res.data;
			if (people.length > 0) {
				people.forEach(function(people) {
					$("ul#display_people").append("<p>" + people.name + "</p>");
				});
			} else {
				$("ul#display_people").append("<p>No results.</p>");
			}

		});
	});

	/**** CAR SUBMIT *****/
	
	$( "#car_form" ).submit(function( e ) {
	 alert('xxx')
	  e.preventDefault();
	  var license = $("input[name=license]").val();
	  $("ul#display_owners").html("");

	  $.get(prepend + "car/" + license + "/people-owner", function(res) {
			console.info(res.data);
			var people = res.data;
			if (people.length > 0) {
				people.forEach(function(people) {
					$("ul#display_owners").append("<p>" + people.name + "</p>");
				});
			} else {
				$("ul#display_owners").append("<p>No results.</p>");
			}

		});

	});


	/**** HOUSE SUBMIT *****/
	
	$( "#search_house" ).submit(function( e ) {
	 console.clear();
	  e.preventDefault();
	  var personsName = $("input[name=name]").val();
	  $("#results").html("");
	  
	  	$.get(prepend + "people/" + personsName + "/house-street", function(res) {
			
			var data = res.data;
			
			if ( !jQuery.isEmptyObject(data) ) {
				
					$("#results").append("<p>" + data.number + ' ' +  data.name + "</p>");
				
			} else {
				
				$("#results").append("<p>No results.</p>");
			}

		});

	});


});