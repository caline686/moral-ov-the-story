const presentToday = attendanceData.filter(rec => rec.date === todayDate() && rec.status === 'Present' && students.some(s => s.id === rec.id));
const uniquePresentIds = [...new Set(presentToday.map(rec => rec.id))];
document.getElementById('todaysAttendance').innerText = uniquePresentIds.length;