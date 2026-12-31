
// ==================================================
//  USUARIOS DEL SISTEMA
// ==================================================
const users = [
  {
    username: "admin",
    password: "1234",
    name: "Administrador",
    role: "admin"
  },
  {
    username: "gerente1",
    password: "1234",
    name: "Gerente Liverpool",
    role: "gerente",
    cartera: "liverpool"
  },
  {
    username: "asesor1",
    password: "1234",
    name: "Asesor Liverpool",
    role: "asesor",
    cartera: "liverpool"
  }
];
// ==================================================
//  DATOS DE EJEMPLO
// ==================================================
const clients = [
  {
    id: "19103",
    account: "0000013000048047604",
    name: "Gerardo Yair Montoya Jimenez",
    phone: "5580313182",
    email: "denkaer@gmail.com",
    cartera: "liverpool",
    status: "atrasada",
    saldo: 19306.50,

    domicilios: [
	  {
		tipo: "Casa",
		calle: "Av. Insurgentes Sur 3000",
		colonia: "Insurgentes Cuicuilco",
		delegacion: "Coyoacán",
		estado: "Ciudad de México",
		cp: "04530",
		mapa: "Av. Insurgentes Sur 3000, Ciudad de México"
	  }
	]
  },

  {
    id: "19104",
    account: "000002",
    name: "Ana López",
    phone: "5555678",
    email: "ana@mail.com",
    cartera: "bradescard",
    status: "activa",
    saldo: 0
  }
];
// ==================================================
// DASHBOARD DATA
// ==================================================

const dataCarteras = {
  liverpool: {
    clientes: 1240,
    mora: 19306500,
    recuperacion: [320000, 450000, 380000, 520000, 610000, 580000, 740000],
    aging: {
      "1-30": 7200000,
      "31-60": 4800000,
      "61-90": 3200000,
      "+90": 4100000
    }
  },

  bradescard: {
    clientes: 860,
    mora: 8200000,
    recuperacion: [120000, 180000, 210000, 260000, 300000, 280000, 350000],
    aging: {
      "1-30": 3100000,
      "31-60": 2200000,
      "61-90": 1400000,
      "+90": 1500000
    }
  },

  sears: {
    clientes: 640,
    mora: 5300000,
    recuperacion: [90000, 120000, 150000, 180000, 210000, 200000, 260000],
    aging: {
      "1-30": 2100000,
      "31-60": 1600000,
      "61-90": 900000,
      "+90": 700000
    }
  }
};
