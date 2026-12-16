using System.IO;
using System.Runtime.InteropServices.Marshalling;
namespace muzeumok
{
    internal class Program
    {
        static void Main(string[] args)
        {

            List <Adat> adatok = new List <Adat> ();

            string[] sorok = File.ReadAllLines("muzdat.txt");

            string arak = sorok[0];

            

            for(int i = 1;i < sorok.Length;i++)
            {
                adatok.Add(new Adat(sorok[i]));
            }

            

            Console.WriteLine("2.feladat");
            Console.WriteLine($"Az adott napon összesen {adatok.Count} látogató volt.");
            Console.WriteLine();

            Console.WriteLine("3.feladat");







        }
    }
}
