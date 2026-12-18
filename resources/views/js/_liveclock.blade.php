<script>
	function LiveClockJS() {
		// Force Eastern Time regardless of the user’s system timezone
		let options = {
			hour: '2-digit',
			minute: '2-digit',
			second: '2-digit',
			hour12: true,
			timeZone: 'America/New_York'
		};

		let formatter = new Intl.DateTimeFormat([], options);
		let parts = formatter.formatToParts(new Date());

		let time = '';
		let ampm = '';

		parts.forEach(p => {
			if (p.type === 'hour' || p.type === 'minute' || p.type === 'second') {
				time += (time ? ':' : '') + p.value;
			}
			if (p.type === 'dayPeriod') {
				ampm = p.value.toUpperCase();
			}
		});

		$(".time").html(time);
		$(".am-pm").html(ampm);

		ResetHintRefresh();

		setTimeout(LiveClockJS, 1000);
	}

	/*
	 * Reset hint on the clock icon.
	 * Dailies reset at midnight Eastern. Weekly dailies reset at midnight Eastern going into Monday
	 * (see Daily::getNextDateAttribute), and are only mentioned when an active weekly daily exists.
	 */
	const ResetHintIsEastern = Intl.DateTimeFormat().resolvedOptions().timeZone === 'America/New_York';

	function ResetHintSecondsUntil() {
		let parts = {};
		new Intl.DateTimeFormat('en-US', {
			timeZone: 'America/New_York',
			hourCycle: 'h23',
			hour: '2-digit',
			minute: '2-digit',
			second: '2-digit',
			weekday: 'short'
		}).formatToParts(new Date()).forEach(p => parts[p.type] = p.value);

		let toMidnight = 86400 - (parseInt(parts.hour) * 3600 + parseInt(parts.minute) * 60 + parseInt(parts.second));
		let day = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(parts.weekday);
		let midnightsToMonday = ((1 - day + 7) % 7) || 7;

		return {
			daily: toMidnight,
			weekly: toMidnight + (midnightsToMonday - 1) * 86400
		};
	}

	function ResetHintDuration(seconds) {
		let d = Math.floor(seconds / 86400);
		let h = Math.floor((seconds % 86400) / 3600);
		let m = Math.floor((seconds % 3600) / 60);
		if (d > 0) return d + 'd ' + h + 'h';
		if (h > 0) return h + 'h ' + m + 'm';
		return m + 'm ' + (seconds % 60) + 's';
	}

	function ResetHintLocal(seconds, withDay) {
		if (ResetHintIsEastern) return '';
		let at = new Date(Date.now() + seconds * 1000);
		let opts = { hour: 'numeric', minute: '2-digit' };
		if (withDay) opts.weekday = 'short';
		return ' (' + at.toLocaleTimeString([], opts) + ' your time)';
	}

	function ResetHintHtml(el) {
		let s = ResetHintSecondsUntil();
		let html = '<strong>Dailies reset</strong> at midnight ET<br>in ' + ResetHintDuration(s.daily) + ResetHintLocal(s.daily, false);
		if ($(el).data('weekly') == 1) {
			html += '<br><br><strong>Weekly dailies reset</strong> Monday at midnight ET<br>in ' + ResetHintDuration(s.weekly) + ResetHintLocal(s.weekly, true);
		}
		return html;
	}

	// Keeps an open hint counting down
	function ResetHintRefresh() {
		$('.clock-reset-hint').each(function() {
			let tip = $(this).attr('aria-describedby');
			if (tip) $('#' + tip + ' .tooltip-inner').html(ResetHintHtml(this));
		});
	}

	$('.clock-reset-hint').tooltip({
		html: true,
		placement: 'top',
		trigger: 'hover focus',
		title: function() {
			return ResetHintHtml(this);
		}
	});

	LiveClockJS();

	function LiveClockJS_Determine(offset){
		let date = new Date();
		date.setUTCMinutes(date.getUTCMinutes() + parseInt(offset));

		let h = date.getUTCHours(); // 0–23
		let m = date.getUTCMinutes();
		let s = date.getUTCSeconds();

		// Convert to 12-hour format
		let ampm = h >= 12 ? "PM" : "AM";
		h = h % 12;
		h = h ? h : 12; // 0 becomes 12 for 12-hour clock

		// Zero-pad
		h = (h < 10) ? "0" + h : h;
		m = (m < 10) ? "0" + m : m;
		s = (s < 10) ? "0" + s : s;

		let time = h + ":" + m + ":" + s;

		return { time, ampm };
	}

</script>
