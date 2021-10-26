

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
		],
		onReady: function (selectedDates, dateStr, instance) {
			//updateSchedule(selectedDates[0]);
		},
		onChange: function (selectedDates, dateStr, instance) {
			updateSchedule(selectedDates[0]);
		},
	};
	jQuery(".flatpickr").flatpickr(config);

	function updateSchedule(selectedDate) {
		var token = jQuery("#token").attr("name");
		var dateStr = `${selectedDate.getFullYear()}-${selectedDate.getMonth()+1}-${selectedDate.getDate()}`;
		jQuery.ajax({
			//url: "#",
			type: "GET",
			data: { [token]: "1", task: "updateschedule", format: "json", date: dateStr},
			success: function (result, status, xhr) { 
				displaySchedule(result);
			},
			error: function () { console.log('ajax call failed'); },
		});
	}

	function htmlentities(rawStr) {
		var encodedStr = rawStr.replace(/[\u00A0-\u9999<>\&]/g, function (i) {
			return '&#' + i.charCodeAt(0) + ';';
		});
		return encodedStr;
	}

	function displaySchedule(result) {
		console.log("result: %o", result);
		if (result.success) {
			var html = Mustache.render(template, { data: result.data });
			// for (var i = 0; i < result.data.length; i++) {
			// 	html = `<div class="flex - container">`;
			// 	html += `<div class="dot ${result.data[i].important ? 'new' : ''}">&nbsp;</div>`;
			// 	html += `<div class="c2 js_tooltip">`;
			// 	html += htmlentities(result.data[i].teacher_token);
    //             <?php if (!empty($row->teacher_long)) : ?>
    //                 <span class="js_tooltiptext"><?= htmlentities($row->teacher_long) ?></span>
    //             <?php endif ?>
    //         </div>
    //         <div class="c3 js_tooltip">
    //             <?= $row->hour ?>
    //             <?php if (!empty($row->block)) : ?>
    //                 <span class="js_tooltiptext"><?= htmlentities($row->block) . '. Block' ?></span>
    //             <?php endif ?>
    //         </div>
    //         <div class="c4 js_tooltip">
    //             <?= htmlentities($row->class_token) ?>
    //             <?php if (!empty($row->class_long)) : ?>
    //                 <span class="js_tooltiptext"><?= htmlentities($row->class_long) ?></span>
    //             <?php endif ?>
    //         </div>
    //         <div class="c5 js_tooltip">
    //             <?= htmlentities($row->substitute_token) ?>
    //             <?php if (!empty($row->substitute_long)) : ?>
    //                 <span class="js_tooltiptext"><?= htmlentities($row->substitute_long) ?></span>
    //             <?php endif ?>
    //         </div>
    //         <div class="c6 js_tooltip">
    //             <?= htmlentities($row->lesson_token) ?>
    //             <?php if (!empty($row->lesson_long)) : ?>
    //                 <span class="js_tooltiptext"><?= htmlentities($row->lesson_long) ?></span>
    //             <?php endif ?>
    //         </div>
    //         <div class="c7 js_tooltip">
    //             <?= htmlentities($row->room_token) ?>
    //             <?php if (!empty($row->room_long)) : ?>
    //                 <span class="js_tooltiptext"><?= htmlentities($row->room_long) ?></span>
    //             <?php endif ?>
    //         </div>
    //     </div>
    // <?php endforeach ?>
//			}
			jQuery("#schedule").html(html);
		} else {
			var msg = result.message;
			if ((result.messages) && (result.messages.error)) {
				for (var j = 0; j < result.messages.error.length; j++) {
					msg += "<br/>" + result.messages.error[j];
				}
			}
			jQuery("#schedule").html(msg);
		}
	}
});