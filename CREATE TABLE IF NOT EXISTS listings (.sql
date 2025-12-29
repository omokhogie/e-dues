CREATE TABLE IF NOT EXISTS listings (
    dcode TEXT PRIMARY KEY,
    fullname TEXT NOT NULL,
    matnumber TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT NOT NULL,
    address TEXT NOT NULL,
    department TEXT NOT NULL,
    password TEXT NOT NULL,
    cpassword TEXT NOT NULL

);
CREATE TABLE IF NOT EXISTS payment (
    dcode TEXT NOT NULL,
    fullname TEXT NOT NULL,
    matnumber TEXT NOT NULL,
    department TEXT NOT NULL,
    amount TEXT NOT NULL,
    level TEXT NOT NULL,
    date TEXT NOT NULL

);