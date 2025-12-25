import turtle

t = turtle.Turtle()
t.speed(0)
t.pensize(2)

# المستطيل الخارجي
t.penup()
t.goto(-200, -150)
t.pendown()
for i in range(2):
    t.forward(400)
    t.left(90)
    t.forward(300)
    t.left(90)

# المستطيل الداخلي
t.penup()
t.goto(-180, -130)
t.pendown()
for i in range(2):
    t.forward(360)
    t.left(90)
    t.forward(260)
    t.left(90)

# الفتحة العلوية (باب علوي)
t.penup()
t.goto(-60, 130)
t.setheading(-270)
t.pendown()
t.forward(10)
t.setheading(0)
t.forward(120)
t.setheading(-100)
t.forward(10)

# الفتحة السفلية (باب سفلي)
t.penup()
t.goto(-60, -130)
t.setheading(270)
t.pendown()
t.forward(10)
t.setheading(0)
t.forward(120)
t.setheading(90)
t.forward(10)

# السهم للأسفل (سهم بسيط)
t.penup()
t.goto(0, -140)
t.setheading(-90)
t.pendown()
t.forward(20)
t.left(135)
t.forward(10)
t.penup()
t.goto(0, -160)
t.pendown()
t.setheading(-45)
t.forward(10)

t.hideturtle()
turtle.done()
