function shareToMastodon() {
    const url = window.location;
    const getHeadline = document.getElementById("the_title").innerHTML;
    var encodeHeadline = encodeURIComponent(getHeadline);
    const mastodonURL = `https://share.joinmastodon.org/#text=${encodeHeadline}%20${url}`;
    document.getElementById('mastodon-link').href = mastodonURL;
  }

  