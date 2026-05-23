function verify(type, input) {
  var regexes = {
    email: /^([\S]+)@([\S]+)\.([\S]+)$/,
    phone: /^[0-9]{10}$/,
    code: /^([a-zA-Z]{3})\-([0-9]{3})$/,
    roll: /^([0-9]{3})\/([a-zA-Z]{2})\/([0-9]{2})$/,
    name: /^[a-zA-Z ']+$/,
    num: /^[0-9]+$/,
  };
  return input.match(regexes[type]) == null ? false : true;
}

$(document).ready(function () {
  $("#save-profile").show();

  $("#save-profile").click(function (e) {
    e.preventDefault();
    updateProfile($(this));
  });

  $("input[name=name], input[name=phone], input[name=email]").on(
    "keyup change",
    function () {
      $("#save-profile").slideDown("fast");
    },
  );

  $("#avatar-input").on("change", function () {
    var f = this.files[0];
    if (!f) return;

    var allowed = ["image/jpeg", "image/png", "image/gif"];
    if (allowed.indexOf(f.type) === -1) {
      alert("Only JPG/PNG/GIF images allowed");
      return;
    }
    if (f.size > 2 * 1024 * 1024) {
      alert("File too large (max 2MB)");
      return;
    }

    var reader = new FileReader();
    reader.onload = function (e) {
      var img = $("#avatar-img");
      if (img.length) {
        img.attr("src", e.target.result);
      } else {
        $("#avatar-initials").remove();
        $("#profile-avatar").html(
          '<img id="avatar-img" src="' +
            e.target.result +
            '" alt="Avatar" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">',
        );
      }
    };
    reader.readAsDataURL(f);

    var fd = new FormData();
    fd.append("avatar", f);
    var btn = $("#avatar-change");
    btn.prop("disabled", true).text("Uploading...");

    $.ajax({
      url: "php/upload_avatar.php",
      type: "post",
      data: fd,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (r) {
        if (r.error === "none") {
          location.reload();
        } else {
          alert("Upload failed: " + r.error);
        }
      },
      error: function (xhr, status, err) {
        console.error(
          "Avatar upload error",
          status,
          err,
          xhr && xhr.responseText,
        );
        alert("Unable to upload avatar right now.");
      },
      complete: function () {
        btn.prop("disabled", false).text("Change Photo");
      },
    });
  });
});

function updateProfile(a) {
  var name =
    $("input[name=name]").val() == null ? "" : $("input[name=name]").val();
  var phone =
    $("input[name=phone]").val() == null ? "" : $("input[name=phone]").val();
  var email =
    $("input[name=email]").val() == null ? "" : $("input[name=email]").val();

  if (!verify("name", name)) {
    alert("Invalid Name!");
    return;
  }
  if (!verify("phone", phone)) {
    alert("Invalid Phone!");
    return;
  }
  if (!verify("email", email)) {
    alert("Invalid Email!");
    return;
  }

  $.ajax({
    url: "php/update_profile.php",
    type: "post",
    data: { name: name, phone: phone, email: email },
    dataType: "json",
    success: function (r) {
      switch (r.error) {
        case "phone":
          alert("Invalid Phone!");
          break;
        case "email":
          alert("Invalid Email!");
          break;
        case "name":
          alert("Invalid Name!");
          break;
        case "exists":
          alert("This email id is already in use!");
          break;
        case "none":
          a.html("Saved!");
          setTimeout(function () {
            window.location = "";
          }, 500);
          break;
        case "not_found":
        case "failure":
          alert(
            "We are facing some troubles at out server side. Logging you out for security",
          );
          window.location = "logout.php";
          break;
      }
    },
  });
}
