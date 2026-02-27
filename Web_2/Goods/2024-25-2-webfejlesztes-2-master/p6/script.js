CONTEXT.strokeStyle = 'red'
CONTEXT.fillStyle = 'pink'
CONTEXT.lineWidth = 6
CONTEXT.beginPath()
CONTEXT.moveTo(70,200)
CONTEXT.lineTo(70,20)
CONTEXT.lineTo(250,200)
//CONTEXT.lineTo(20,200)
CONTEXT.closePath()
CONTEXT.fill()
CONTEXT.stroke()

CONTEXT.strokeStyle = 'green'
CONTEXT.fillStyle = 'orange'
CONTEXT.lineWidth = 10
CONTEXT.beginPath()
CONTEXT.fillRect(72,208,180,50)
CONTEXT.strokeRect(72,208,180,50)

CONTEXT.beginPath()
CONTEXT.strokeStyle = 'black'
CONTEXT.fillStyle = 'gray'
CONTEXT.lineWidth = 10
CONTEXT.arc(102,258,25,0,Math.PI*2)
CONTEXT.fill()
CONTEXT.stroke()
CONTEXT.beginPath()
CONTEXT.arc(222,258,25,0,Math.PI*2)
CONTEXT.fill()
CONTEXT.stroke()

CONTEXT.beginPath()
CONTEXT.fillStyle = 'blue'
CONTEXT.font = "26px Consolas"
CONTEXT.fillText("Szia Lajos!",82,196)
CONTEXT.closePath()

CONTEXT.drawImage(img,0,0,200,125)