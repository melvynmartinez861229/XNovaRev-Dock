function submitftp()
{
	var params = '?mode=ajax&action=ftp&'+$('#ftp').serialize();
	if(window.location.search.indexOf('lang=') > -1) {
		var lang = window.location.search.split('lang=')[1].split('&')[0];
		params += '&lang='+lang;
	}
	$.get(params, function(data) {
		if(data == "")
			document.location.reload();
		else
			Dialog.alert(data);
	});
}

function submitinstall()
{
	var params = '?mode=ajax&action=install&'+$('#install').serialize();
	var lang = 'es';
	if(window.location.search.indexOf('lang=') > -1) {
		lang = window.location.search.split('lang=')[1].split('&')[0];
		params += '&lang='+lang;
	}
	$.getJSON(params, function(data) {
		alert(data.msg);
		if(!data.error)
			document.location.href = '?mode=ins&page=2&lang='+lang;
	});
	return false;
}