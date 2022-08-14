jQuery(document).ready(function() {

	// Initialize the datepicker
	const weekend = [0, 6];
	const initDate = new Date(filter_date);
	if (weekend.includes(initDate.getDay())) {
		var offset = Math.abs(initDate.getDay() - 7) % 7;
		initDate.setDate(initDate.getDate() + offset + 1);
	}
	flatpickr.localize(flatpickr.l10ns.de);
	var config = {
		dateFormat: "d.m.Y",
		weekNumbers: true,
		defaultDate: initDate,
		minDate: new Date().setDate(new Date().getDate() - 365),
		maxDate: new Date().setDate(new Date().getDate() + 7),
		disable: [
			function (date) {
				// return true to disable weekend
				return (date.getDay() === 0 || date.getDay() === 6);
			}
		],
		onChange: function (selectedDates, dateStr, instance) {
			var selectedDate = selectedDates[0];	
			filter_date = `${selectedDate.getFullYear()}-${selectedDate.getMonth() + 1}-${selectedDate.getDate()}`;
			updateSchedule(filter_date, filter_order, filter_order_dir);
		},
	};
	jQuery(".flatpickr").flatpickr(config);

});
function tableOrdering(order, dir, id) {
	if (filter_order === order) {
		dir = filter_order_dir;
	}
	filter_order = order;
	filter_order_dir = toggleOrder(dir);
	setHeaderDir(id, filter_order_dir);
	updateSchedule(filter_date, filter_order, filter_order_dir);
}
function toggleOrder(dir) {
	if (dir.toLowerCase() === "asc") {
		return "desc";
	}
	return "asc";
}
let lastId = "";
function setHeaderDir(id, order) {
	if (lastId) setHeaderDirInternal(lastId, "");
	setHeaderDirInternal(id, order);
	lastId = id;
}
function setHeaderDirInternal(id, order) {
	let element = document.getElementById(id);
	if (element == null) {
		console.log(id + " not found!");
		return;
	}
	let a = element.children[0].children[0];
	if (order.toLowerCase() === "asc") {
		a.attributes[0].value = "icon-arrow-up-3";
	} else if (order.toLowerCase() === "desc") {
		a.attributes[0].value = "icon-arrow-down-3";
	}
	else {
		a.attributes[0].value = "";
	}
}

function updateSchedule(selectedDate, order, dir) {
	var token = jQuery("#token").attr("name");
	jQuery.ajax({
		type: "GET",
		data: { [token]: "1", task: "updateSchedule", format: "json", date: selectedDate, order: order, dir: dir },
		success: function (result, status, xhr) {
			displaySchedule(result);
		},
		error: function () { console.log('ajax call failed'); },
	});
}

function displaySchedule(result) {
	if (result.success) {
		var html = Mustache.render(hint_tpl, { data: result.data });
		jQuery("#hint").html(html);
		html = Mustache.render(schedule_tpl, { data: result.data });
		jQuery("#schedule").html(html);
<<<<<<< src/com_jschedule/site/js/scripts.js
		html = Mustache.render(schedule_sum_tpl, { data: result.data });
		jQuery("#sum1").html(html);
		html = Mustache.render(supervision_tpl, { data: result.data });
		jQuery("#supervision").html(html);
		html = Mustache.render(supervision_sum_tpl, { data: result.data });
		jQuery("#sum2").html(html);
=======
		html = Mustache.render(supervision_tpl, { data: result.data });
		jQuery("#supervision").html(html);
		html = Mustache.render(sum_tpl, { data: result.data });
		jQuery("#sum").html(html);
>>>>>>> src/com_jschedule/site/js/scripts.js
	} else {
		var msg = result.message;
		if ((result.messages) && (result.messages.error)) {
			for (let value of result.messages.error) {
				msg += "<br/>" + value;
			}
		}
		jQuery("#schedule").html(msg);
	}
}
