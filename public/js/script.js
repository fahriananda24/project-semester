let container = document.getElementById('container')

toggle = () => {
	container.classList.toggle('sign-in')
	container.classList.toggle('sign-up')
}
function back(){
    window.location.href="/auth"
}
setTimeout(() => {
	container.classList.add('sign-in')
}, 200)
