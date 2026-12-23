// Member 1 : Login, Sign Up, Forgot Password, Profile

function checkPasswords(form) {
    return form.password.value !== form.confirm_password.value ? { confirm_password: "Password does not match" } : {};
}

function initLoginPage() {
    bindForm(byId("loginForm"), "login", {
        done({ page }) {
            location.href = "index.php?page=" + page;
        }
    });
}

function initSignupPage() {
    bindForm(byId("signupForm"), "signup", {
        check: checkPasswords,
        done({ email }, form) {
            form.reset();
            showMessage(form, `Account created for ${email}. You can log in now.`);
        }
    });
}

function initForgotPage() {
    const questionForm = byId("questionForm");
    const resetForm = byId("resetForm");

    bindForm(questionForm, "forgot_question", {
        done({ question }) {
            resetForm.elements.email.value = byId("email").value;
            byId("questionText").textContent = question;
            questionForm.hidden = true;
            resetForm.hidden = false;
        }
    });
    bindForm(resetForm, "forgot_reset", {
        check: checkPasswords,
        done() {
            resetForm.reset();
            showMessage(resetForm, "Password changed. You can log in now.");
        }
    });
}

function initProfilePage() {
    bindForm(byId("profileForm"), "profile_save", {
        check: needOneTick("goals", "Select at least one goal"),
        done(data, form) {
            showMessage(form, "Profile saved.");
        }
    });
}
