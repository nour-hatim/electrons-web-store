document.addEventListener('DOMContentLoaded', function() {
    const signInForm = document.getElementById('signInForm');
    const signUpForm = document.getElementById('signUpForm');
    const signInToggle = document.getElementById('signInToggle');
    const signUpToggle = document.getElementById('signUpToggle');
    const signInLink = document.getElementById('signInLink');
    const signUpLink = document.getElementById('signUpLink');

    signInToggle.addEventListener('click', function() {
        signUpForm.classList.remove('active');
        signInForm.classList.add('active');
        signInToggle.classList.add('active');
        signUpToggle.classList.remove('active');
    });

    signUpToggle.addEventListener('click', function() {
        signInForm.classList.remove('active');
        signUpForm.classList.add('active');
        signUpToggle.classList.add('active');
        signInToggle.classList.remove('active');
    });

    signInLink.addEventListener('click', function(event) {
        event.preventDefault();
        signInForm.classList.add('active');
        signUpForm.classList.remove('active');
        signInToggle.classList.add('active');
        signUpToggle.classList.remove('active');
    });

    signUpLink.addEventListener('click', function(event) {
        event.preventDefault();
        signUpForm.classList.add('active');
        signInForm.classList.remove('active');
        signUpToggle.classList.add('active');
        signInToggle.classList.remove('active');
    });
});
