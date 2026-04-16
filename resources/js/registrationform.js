document.querySelector('#regis-Btn').addEventListener('click', async (params) => {
    try {
        fetch('/api/register', {
            method: 'post',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                lastname:document.querySelector('#lastNameDB').value,
                firstname:document.querySelector('#firstNameDB').value,
                middlename:document.querySelector('#middleNameDB').value,
                gender:document.querySelector('#genderDB').value,
                dateofbirth:document.querySelector('#dateofbirthDB').value,
                email:document.querySelector('#emailDB').value,
                contact:document.querySelector('#contactDB').value,
                address:document.querySelector('#addressDB').value,
                password:document.querySelector('#passwordDB').value,
                alert_email:document.querySelector('#alert_emailDB').value,
                alert_sms:document.querySelector('#alert_smsDB').value,
            })
        })
    } catch (error) {
        console.error(error)
    }
})