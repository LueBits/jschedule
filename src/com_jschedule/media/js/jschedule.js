jQuery(document).ready(function () {

	// Initialize the datepicker
	const weekend = [0, 6];
	const initDate = new Date(filter_date);
	if (weekend.includes(initDate.getDay())) {
		let offset = Math.abs(initDate.getDay() - 7) % 7;
		initDate.setDate(initDate.getDate() + offset + 1);
	}
	flatpickr.localize(flatpickr.l10ns.de);
	let config = {
		dateFormat: "d.m.Y",
		weekNumbers: true,
		defaultDate: initDate,
		minDate: new Date().setDate(new Date().getDate() - 365),
		maxDate: new Date().setDate(new Date().getDate() + 90),
		disable: [
			function (date) {
				// return true to disable weekend
				return (date.getDay() === 0 || date.getDay() === 6);
			}
		],
		onChange: function (selectedDates, _dateStr, _instance) {
			let selectedDate = selectedDates[0];
			filter_date = `${selectedDate.getFullYear()}-${selectedDate.getMonth() + 1}-${selectedDate.getDate()}`;
			updateSchedule(filter_date, filter_order, filter_order_dir);
		},
	};
	jQuery(".flatpickr").flatpickr(config);

});
function tableOrdering(order, dir, col_id) {
	if (filter_order === order) {
		dir = filter_order_dir;
	}
	filter_order = order;
	filter_order_dir = toggleOrder(dir);
	updateSchedule(filter_date, filter_order, filter_order_dir, col_id);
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

function updateSchedule(selectedDate, order, dir, col_id = '') {
	let token = jQuery("#token").attr("name");
	jQuery.ajax({
		type: "GET",
		data: { token: token, task: "ajax.update", format: "json", date: selectedDate, order: order, dir: dir },
		success: function (result, textStatus, _xhr) {
			console.log(textStatus);
			displaySchedule(result);
			console.log("set " + col_id + " to " + dir);
			setHeaderDir(col_id, dir);
		},
		error: function (_xhr, textStatus, errorThrown) {
			console.log('ajax call failed: ' + textStatus);
			console.log(errorThrown);
		},
	});
}

function displaySchedule(result) {
	if (result.success) {
		let html = Mustache.render(hint_tpl, { data: result.data });
		jQuery("#hint").html(html);
		html = Mustache.render(schedule_tpl, { data: result.data });
		jQuery("#schedule").html(html);
		html = Mustache.render(schedule_sum_tpl, { data: result.data });
		jQuery("#sum1").html(html);
		html = Mustache.render(supervision_tpl, { data: result.data });
		jQuery("#supervision").html(html);
		html = Mustache.render(supervision_sum_tpl, { data: result.data });
		jQuery("#sum2").html(html);
	} else {
		let msg = result.message;
		if (result.messages?.error) {
			for (let value of result.messages.error) {
				msg += "<br/>" + value;
			}
		}
		jQuery("#schedule").html(msg);
	}
}
