# Hello World
# print("sekarang hari jum'at");

# Number
# print(1);

# # Math
# # Perjumlahan
# print(1 + 3);
# # Pengurangan
# print(1 - 3);
# # Perkalian
# print(1 * 3);
# # Pembagian
# print(1 / 3);

# Variabel
# hello = 'Hello World';
# print(hello);

# String format
# no = 17;
# namaDepan = 'Muhammad';
# namaTengah = 'Ryan Handhika';
# namaBelakang = 'Susanto';
# print(f'{no} Hallo {namaDepan} {namaTengah} {namaBelakang}');

# # Input function
# nama = input("Siapa nama anda? ");
# print(f"Hai {nama}, Selamar sore");
# a = float(input("Masukan angka pertama : "));
# b = float(input("Masukan angka kedua : "));
# hasil = a + b;
# print("hasil = " + str(hasil));

# # Tipe data boolean
# punyaPacar = True;
# jomblo = False;
# print(punyaPacar);
# print(jomblo);

# # Logical Operation
# print(True and True);
# print(True and False);
# print(False and True);
# print(False and False);

# print(True or True);
# print(True or False);
# print(False or True);
# print(False or False);

# # Operator perbandingan

# # Function
# course = "python for beginners"
# print(course.find('beginners'));
# print("for" in course);

# # Statement if pthon
# followers = 110;
# if followers > 100:
#     print("You have many a followers");
# elif followers > 50:
#     print("Not bad");
# else:
#     print("You followers so low");

# # exercise (Menghitung lebar atau keliling persegi panjang)

# # Masukan angka
# panjang = int(input("Panjang = "));
# lebar = int(input("Lebar = "));
# tinggi = int(input("Tinggi = "));

# # pilih ingin menghitung lebar atau keliling
# pilihan = input("(L)-lebar atau (K)-keliling = ");

# # penggunaan statement if
# if pilihan.upper() == "L":
#     proses = panjang * tinggi;
#     print(proses);
# else:
#     proses = panjang * lebar * tinggi;
#     print(proses);

# # While loop
# i = 1;
# while i <= 10:
#     print(i * 'O');
#     i = i + 1;

# #  for loop
# numbers = [1,2,3,4,5,6,7];
# for item in numbers:
#     print(item);

# use len function
# name = "Ryan";
# if len(name) < 3:
#     print("Nama yang anda masukan salah");
# elif len(name) > 50:
#     print("Nama yang anda masukan terlalu panjang");
# else:
#     print("Nama yang bagus");

# Guessing Game
# secretNumber = 4;
# guessCount = 0;
# guessLimit = 3;
# while guessCount < guessLimit:
#     guess = int(input("Guess : "));
#     guessCount += 1;
#     if guess == secretNumber:
#         print("You won");
#         break
# else:
#     print("Sorry, you failed!");

# Car Game
# step one
# command = "";
# while True:
#     command = input("-> ");
#     if command.lower() == 'start':
#         print("Car started...Ready to go!");
#     elif command.lower() == 'stop':
#         print("Car stopped");
#     elif command.lower() == 'help':
#         print("""
# start - to start the car
# stop - to stop the car
# quit - to exit
#               """);
#     elif command.lower() == 'quit':
#         break;
#     else:
#         print("I don't understand than...");

# step two
# command = "";
# started = False;
# while True:
#     command = input("-> ");
#     if command.lower() == 'start':
#         if started:
#             print("Car is already started!");
#         else:
#             started = True;
#             print("Car started...");
#     elif command.lower() == 'stop':
#         if not started:
#             print("Car is already stopped!");
#         else:   
#             started = False;
#             print("Car stopped");
#     elif command.lower() == 'help':
#         print("""
# start - to start the car
# stop - to stop the car
# quit - to exit
#               """);
#     elif command.lower() == 'quit':
#         break;
#     else:
#         print("I don't understand than...");

# for loop
# name = ['ryan','zaldi','ari','zacky','nopal']; 
# for item in name:
#     print(item);

# Nested loops
# for x in range(4):
#     for y in range(3):
#         print(f"({x}, {y})");

# exercise nested loops
# simple 
# numbers = [5,2,5,2,2];
# for x_count in numbers:
#     print(x_count * "X");
# # complex
# numbers = [5,2,5,2,2];
# for x_count in numbers:
#     output = '';
#     for count in range(x_count):
#         output += 'X'
#         print(output);

# List
# numbers = [10,25,33,90,17];
# print(max(numbers));
# print(min(numbers));

# 2D List
# matrix = [
#     [1, 2, 3],
#     [4, 5, 6],
#     [7, 8, 9]
# ];
# for row in matrix:
#     for item in row:
#         print(item);

# List Method
# - .append() -> (untuk memasukan value baru ke dalam variabel dan otomatos di letakan paling terakhir dari value yang sudah ada sebelumnya)
# - .insert() -> (untuk memasukan value baru ke dalam variable dan juga bisa mengatur letak value yang di inginkan sesuai index)
# - .remove() -> (untuk menghapus value tertentu pada variabel)
# - .clear() -> (untuk menghapus semua value pada variabel)
# - .pop() -> (untuk menghapus value yang terletak paling kanan/terakhir pada variabel)
# - .index() -> (untuk mengetahui index dari value tertentu)
# - print(50 in numbers) -> (digunakan untuk mencari value tertentu apakah ada atau tidak di dalam variabel)
# - print(numbers) -> (digunakan untuk mencari value tertentu apakah ada atau tidak di dalam variabel)
# - print(numbers.count(5)) -> (digunakan untuk menghitung jumlah value tertentu pada variabel)
# - .sort() -> (digunakan untuk mengurutkan value pada variabel dari yang terkecil atau ASC)
# - .reverse() -> (digunakan untuk mengurutkan value pada variabel dari yang terbesar atau DESC)
# - .copy() -> (digunakan untuk menduplikat value pada variabel tertentu)

# numbers = [5,2,1,7,4,5];
# numbers2 = numbers.copy();
# numbers.append(10);
# numbers.insert(1,100);
# numbers.remove(100);
# numbers.clear();
# numbers.pop();
# print(numbers.index(4));
# print(50 in numbers);
# print(numbers.count(5));
# numbers.sort();
# numbers.reverse();
# numbers.append(11);
# print(numbers2);

# example write a program to remove duplicates in a list
# numbers = [1,1,2,2,3,4,5,5,6,7];
# uniques = [];
# for number in numbers:
#     if number not in uniques:
#         uniques.append(number);
# print(uniques);

# tuples
# numbers = (1,2,3);

# unpacking
# coordinates = (1,2,3);
# x,y,z = coordinates;
# print(x,y,z);

# dictionaries
# customer = {
#     'name' : 'Ryan Handhika',
#     'age' : 17,
#     'is verified' : True
# };
# customer['birthdate'] = 'Jan 19 2006';
# print(customer['birthdate']);

# exercise
# numberPhone = input('Phone: ');
# digitMapping = {
#     '1': 'One',
#     '2': 'Two',
#     '3': 'Three',
#     '4': 'Four'
# };
# output = '';
# for character in numberPhone:
#     output += digitMapping.get(character, '!') + ' ';
# print(output);

# emoji converter
# .split() -> (digunakan untuk mengubah sebuah value string menjadi list)
# message = input("-> ");
# words = message.split(" ");
# emojis = {
#     ":)": "😊",
#     ":(": "😞"
# }; 
# output = "";
# for word in words:
#     output += emojis.get(word, word) + " ";
# print(output);

# function
