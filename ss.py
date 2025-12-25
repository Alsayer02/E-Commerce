def length_text(text):
    if not text:
        return ""
    result=""
    count=1
    prev =text[0]
    for char in text[1:]:
        if char == prev:
            count +=1
        else:
            result += prev+'!'+str(count) 
            prev = char
            count =1
    if(count==1):                
        result +=prev+str(count)         
    else:
        result +=prev+ '!'+str(count)    
    return result
input_text="AAAABBBCCDDE"
RLE_text=length_text(input_text)
print(RLE_text)