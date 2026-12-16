using System;
using System.Collections.Generic;
using System.Text;

namespace muzeumok
{
    internal class Adat
    {
        public string idopont;
        public string id;
        public int muzeumKod;
        public string jegytipus;
        
        public Adat(string sor)
        {
            string[] vagas = sor.Split(" ");
            this.idopont = vagas[0];
            this.id = vagas[1];
            this.muzeumKod = Convert.ToInt32(vagas[2]);
            this.jegytipus = vagas[3];
            
        }
    }
}
