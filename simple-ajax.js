function likes() {
  fetch(pld_ajax.ajax_url, {
    method: "POST",
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
    },
    body: new URLSearchParams({
      action: 'pld_like_post'
    })
  })
    .then(data => {
      console.log("message", data);
    })
}
