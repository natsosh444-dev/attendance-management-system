console.log("Loaded login.js");
function verify(type, input) {
  var regexes = {
    email: /^([\S]+)@([\S]+)\.([\S]+)$/,
    phone: /^[0-9]{10}$/,
    code: /^([a-zA-Z]{3})\-([0-9]{3})$/,
    roll: /^([0-9]{3})\/([a-zA-z]{2})\/([0-9]{2})$/,
    name: /^[a-zA-Z \']+$/,
    num: /^[0-9]+$/,
  };
  return input.match(regexes[type]) == null ? false : true;
}
$(document).ready(function () {
  console.log("DOM ready - initializing auth handlers");
  bindAuthSwitch();
  processLogin();
  processSignup();
});
function setAlertState(type, message) {
  if (typeof window.showToast === "function") {
    var toastType = "t-warn";
    if (type === "alert-success") toastType = "t-ok";
    if (type === "alert-danger") toastType = "t-danger";
    window.showToast(message, toastType);
  }
  var $alert = $(".alert");
  $alert.removeClass("hidden alert-warning alert-danger alert-success");
  $alert.addClass(type);
  $alert.find("span").html(message);
}
function clearAlert() {
  if (typeof window.hideToast === "function") {
    window.hideToast();
  }
  $(".alert").addClass("hidden");
}
function showAuthPanel(panel) {
  var showLogin = panel !== "signup";
  $("#panel-login, #login-panel")
    .toggleClass("hidden", !showLogin)
    .toggleClass("active", showLogin);
  $("#panel-signup, #signup-panel")
    .toggleClass("hidden", showLogin)
    .toggleClass("active", !showLogin);
  $(".auth-tab, .auth-toggle-btn").removeClass("active");
  $(
    '.auth-tab[data-panel="' + (showLogin ? "login" : "signup") + '"]',
  ).addClass("active");
  $(
    '.auth-toggle-btn[data-auth-target="' +
      (showLogin ? "login" : "signup") +
      '"]',
  ).addClass("active");
}
function bindAuthSwitch() {
  $("[data-auth-target], .auth-tab[data-panel]").click(function (e) {
    e.preventDefault();
    clearAlert();
    showAuthPanel($(this).data("auth-target") || $(this).data("panel"));
  });
}
function collectFormData(formSelector) {
  var data = {};
  var hasError = false;
  $(formSelector + " input").each(function (k, v) {
    if (!$(v).val().length) {
      setAlertState(
        "alert-warning",
        "Please enter <strong>" + $(v).attr("name") + "</strong> !",
      );
      hasError = true;
      return false;
    }
    data[$(v).attr("name")] = $(v).val();
  });
  return hasError ? false : data;
}
function toggleSubmitState(formSelector, isLoading, defaultText) {
  var $button = $(
    formSelector + " button[type=submit], " + formSelector + " .submit-btn",
  ).first();
  $button.prop("disabled", isLoading);
  $button.text(isLoading ? "Please wait..." : defaultText);
}
function processLogin() {
  $("#login").submit(function () {
    try {
      console.log("login submit triggered");
      clearAlert();
    } catch (e) {
      console.error("processLogin handler error during start", e);
      setAlertState("alert-danger", "Unexpected error in login handler");
      return false;
    }
    var data = collectFormData("#login");
    if (!data) return false;
    toggleSubmitState("#login", true, "Sign In");
    $.ajax({
      url: "php/process_login.php",
      type: "post",
      data: data,
      dataType: "json",
      success: function (r) {
        console.log(r);
        switch (r.error) {
          case "email":
            setAlertState("alert-warning", "Invalid Email");
            break;
          case "db_connect":
            setAlertState(
              "alert-danger",
              "Database connection failed. Please check that MySQL is running.",
            );
            break;
          case "empty":
            setAlertState("alert-warning", "Please fill all the credentials !");
            break;
          case "not_found":
            setAlertState(
              "alert-warning",
              "No such user found! Try signing up.",
            );
            showAuthPanel("signup");
            $("form#signup input[name=email]").val(
              $("form#login input[name=email]").val(),
            );
            $("form#signup input[name=email]").focus();
            break;
          case "incorrect":
            setAlertState("alert-danger", "Incorrect Password!");
            break;
          case "none":
            setAlertState(
              "alert-success",
              '<img src="img/loading.gif"> <strong>Welcome</strong>, you are being logged in ',
            );
            window.location = "";
            break;
          default:
            setAlertState(
              "alert-danger",
              "Unable to sign in right now. Please try again.",
            );
            break;
        }
      },
      error: function (xhr, status, err) {
        console.error("AJAX login error", status, err, xhr && xhr.responseText);
        setAlertState(
          "alert-danger",
          "Unable to sign in right now. Please try again.",
        );
      },
      complete: function () {
        toggleSubmitState("#login", false, "Sign In");
      },
    });
    return false;
  });
}
function processSignup() {
  $("#signup").submit(function () {
    try {
      console.log("signup submit triggered");
      clearAlert();
    } catch (e) {
      console.error("processSignup handler error during start", e);
      setAlertState("alert-danger", "Unexpected error in signup handler");
      return false;
    }
    var data = collectFormData("#signup");
    if (!data) return false;
    if (
      $("#signup input[name=password]").val() !=
      $("#signup input[name=password2]").val()
    ) {
      setAlertState("alert-warning", "Password don't match!");
      return false;
    }
    if ($("#signup input[name=password]").val().length < 6) {
      setAlertState("alert-warning", "Password is smaller than 6 characters!");
      return false;
    }
    if (!verify("phone", data.phone)) {
      setAlertState("alert-warning", "Invalid Phone");
      return false;
    }
    if (!verify("email", data.email)) {
      setAlertState("alert-warning", "Invalid Email");
      return false;
    }
    if (!verify("name", data.name)) {
      setAlertState("alert-warning", "Invalid Name");
      return false;
    }
    toggleSubmitState("#signup", true, "Create Account");
    $.ajax({
      url: "php/process_signup.php",
      type: "post",
      data: data,
      dataType: "json",
      success: function (r) {
        console.log(r);
        switch (r.error) {
          case "email":
            setAlertState("alert-warning", "Invalid Email");
            break;
          case "phone":
            setAlertState("alert-warning", "Invalid Phone");
            break;
          case "name":
            setAlertState("alert-warning", "Invalid Name");
            break;
          case "empty":
            setAlertState("alert-warning", "Fill all the details");
            break;
          case "mismatch":
            setAlertState("alert-warning", "Password don't match");
            break;
          case "small":
            setAlertState(
              "alert-warning",
              "Password is too small! It should be at least 6 characters long",
            );
            break;
          case "exists":
            setAlertState(
              "alert-warning",
              "There already exists an account with that email ID. Try logging in.",
            );
            showAuthPanel("login");
            $("form#login input[name=email]").val(
              $("form#signup input[name=email]").val(),
            );
            $("form#login input[name=email]").focus();
            break;
          case "db_error":
            setAlertState(
              "alert-danger",
              "We are facing troubles at our server side !",
            );
            break;
          case "db_connect":
            setAlertState(
              "alert-danger",
              "Database connection failed. Please check that MySQL is running.",
            );
            break;
          case "none":
            setAlertState(
              "alert-success",
              "You have successfully signed up! Login using the same credentials now.",
            );
            showAuthPanel("login");
            $("form#login input[name=email]").val(
              $("form#signup input[name=email]").val(),
            );
            $("form#login input[name=email]").focus();
            break;
          default:
            setAlertState(
              "alert-danger",
              "Unable to create the account right now. Please try again.",
            );
            break;
        }
      },
      error: function (xhr, status, err) {
        console.error(
          "AJAX signup error",
          status,
          err,
          xhr && xhr.responseText,
        );
        setAlertState(
          "alert-danger",
          "Unable to create the account right now. Please try again.",
        );
      },
      complete: function () {
        toggleSubmitState("#signup", false, "Create Account");
      },
    });
    return false;
  });
}
