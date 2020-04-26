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
	$( "#streets" ).change(function( e ) {
	
	  e.preventDefault();
	  var str = "";
		str = $("#streets option:selected").val();
	  $("ul#car_results").html("");

	  $.get(prepend + "street/" + str + "/cars", function(res) {
			console.info(res.data);
			var cars = res.data;
			if (cars.length > 0) {
				cars.forEach(function(car) {
					$("ul#car_results").append("<p>" + car.brand + " " + car.color + " " + car.license_plate +  "</p>");
				});
			} else {
				$("ul#car_results").append("<p>No results.</p>");
			}

		});

	});

	
	$( "#car_form" ).submit(function( e ) {
	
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