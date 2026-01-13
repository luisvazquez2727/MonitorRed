using System;
using System.Windows.Forms;
using System.Diagnostics;

class TrayApp : ApplicationContext
{
    NotifyIcon trayIcon;

    public TrayApp()
    {
        trayIcon = new NotifyIcon()
        {
            Icon = System.Drawing.SystemIcons.Shield,
            Text = "MonitorRed - Monitor de Red",
            Visible = true,
            ContextMenuStrip = new ContextMenuStrip()
        };

        trayIcon.ContextMenuStrip.Items.Add("Ejecutar script", null, RunScript);
        trayIcon.ContextMenuStrip.Items.Add("Abrir carpeta", null, OpenFolder);
        trayIcon.ContextMenuStrip.Items.Add("Salir", null, Exit);
    }

    void RunScript(object sender, EventArgs e)
    {
        Process.Start(new ProcessStartInfo
        {
            FileName = "powershell.exe",
            Arguments = "-ExecutionPolicy Bypass -File \"C:\\MonitorRed\\scripts\\p1_monitor.ps1\"",
            UseShellExecute = false,
            CreateNoWindow = true
        });
    }

    void OpenFolder(object sender, EventArgs e)
    {
        Process.Start("explorer.exe", "C:\\MonitorRed");
    }

    void Exit(object sender, EventArgs e)
    {
        trayIcon.Visible = false;
        Application.Exit();
    }
}

static class Program
{
    [STAThread]
    static void Main()
    {
        Application.EnableVisualStyles();
        Application.Run(new TrayApp());
    }
}


