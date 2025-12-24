function likes(e) {
  const postId = e.target.dataset.postid;
  fetch(pld_ajax.ajax_url, {
    method: "POST",
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
    },
    body: new URLSearchParams({
      action: 'pld_like_post',
      post_id: postId
    })
  })
    .then(response => response.json())
    .then(data => {
      console.log("message", data);
    })
}
