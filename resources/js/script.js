console.clear();

$(document).ready(function() {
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


	$("#submit").click(function(e) {

		e.preventDefault();

		
		var password = $("input[name=password]").val();
		var email = $("input[name=email]").val();

		$.ajax({
			type: 'POST',
			url: "{{ route('ajaxRequest.post') }}",
			data: {
				name: name,
				password: password,
				email: email
			},
			success: function(data) {
				alert(data.success);
			}
		});

	});
});